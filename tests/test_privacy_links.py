"""Privacy navigation in static HTML, including generated and nested pages."""

from pathlib import Path
import subprocess
import tempfile
import unittest


SCRIPT = Path(__file__).resolve().parents[1] / "scripts/add-privacy-links"


class PrivacyLinksTests(unittest.TestCase):
    def setUp(self):
        temporary = tempfile.TemporaryDirectory()
        self.addCleanup(temporary.cleanup)
        self.root = Path(temporary.name)

    def write(self, name, content):
        path = self.root / name
        path.parent.mkdir(parents=True, exist_ok=True)
        path.write_text(content)
        return path

    def run_script(self):
        subprocess.run(
            ["php", str(SCRIPT), str(self.root)], check=True, capture_output=True
        )

    def test_labels_follow_document_language_at_any_depth(self):
        cases = [
            ("index.html", 'lang="en"', "Privacy Policy", "privacy.html"),
            ("blog/index.html", "lang='de'", "Datenschutz", "../privacy.html"),
            ("other/unterseite/beispiel.html", 'lang="de-DE"', "Datenschutz", "../../privacy.html"),
            ("other/example.htm", "lang=en-GB", "Privacy Policy", "../privacy.html"),
        ]
        for name, language, _, _ in cases:
            self.write(name, f"<html {language}><body>Content</body></html>")
        self.run_script()
        for name, _, label, href in cases:
            with self.subTest(name=name):
                html = (self.root / name).read_text()
                self.assertIn(f'<a href="{href}">{label}</a>', html)
                self.assertLess(html.index('<footer'), html.index('</body>'))

    def test_existing_links_are_preserved_without_adding_duplicates(self):
        cases = [
            ("index.html", "/privacy.html"),
            ("home.html", "privacy.html"),
            ("nested/index.html", "../privacy.html#controller"),
            ("nested/deeper/page.html", "../../privacy.html?from=page&amp;lang=en"),
        ]
        for name, href in cases:
            self.write(name, f'<html lang="en"><body><a href="{href}">Privacy Policy</a></body></html>')
        originals = {name: (self.root / name).read_bytes() for name, _ in cases}
        self.run_script()
        for name, expected in originals.items():
            with self.subTest(name=name):
                self.assertEqual((self.root / name).read_bytes(), expected)

    def test_unrelated_links_and_code_examples_do_not_suppress_footer(self):
        cases = [
            '<a href="privacy.html">A different nested page</a>',
            '<a href="https://example.org/privacy.html">External policy</a>',
            '<!-- <a href="/privacy.html">Commented out</a> -->',
            '<script>const example = \'<a href="/privacy.html">Example</a>\';</script>',
        ]
        for number, content in enumerate(cases):
            self.write(f"nested/{number}.html", f'<html lang="de"><body>{content}</body></html>')
        self.run_script()
        for number in range(len(cases)):
            with self.subTest(number=number):
                self.assertIn('<footer class="site-footer">', (self.root / f"nested/{number}.html").read_text())

    def test_repeat_run_is_idempotent_and_preserves_original_markup(self):
        original = '<!doctype html><html lang="en"><body><script>const text = "</body>";</script></body></html>'
        path = self.write("page.html", original)
        self.run_script()
        once = path.read_text()
        footer = '\n<footer class="site-footer"><a href="privacy.html">Privacy Policy</a></footer>\n'
        self.assertEqual(once, original.replace('</script></body>', '</script>' + footer + '</body>'))
        self.run_script()
        self.assertEqual(path.read_text(), once)

    def test_policy_feeds_and_html_fragments_stay_unchanged(self):
        sources = {
            "privacy.html": '<html lang="en"><body>Privacy Policy</body></html>',
            "blog/rss.xml": '<rss><item><![CDATA[<html lang="de"><body>Content</body></html>]]></item></rss>',
            "fragment.html": '<p>A reusable HTML fragment.</p>',
        }
        for name, content in sources.items():
            self.write(name, content)
        self.run_script()
        for name, content in sources.items():
            with self.subTest(name=name):
                self.assertEqual((self.root / name).read_text(), content)

    def test_robots_exclusions_follow_wildcard_group_and_allow_exceptions(self):
        self.write("robots.txt", """User-agent: NamedBot
Disallow: /blog

User-agent: *
Disallow: /_ # Internal pages
Disallow:
Disallow: /drafts/*
Allow: /drafts/public/
Disallow: /private.html$
Disallow: /same/
Allow: /same/
""")
        excluded = ["_/index.html", "_private/notes/index.html", "_cv.html", "drafts/post.html", "private.html"]
        included = ["blog/index.html", "drafts/public/post.html", "private.html.backup.html", "same/index.html"]
        original = '<html lang="de"><body>Content</body></html>'
        for name in excluded + included:
            self.write(name, original)
        self.run_script()
        for name in excluded:
            with self.subTest(name=name):
                self.assertEqual((self.root / name).read_text(), original)
        for name in included:
            with self.subTest(name=name):
                self.assertIn('<footer class="site-footer">', (self.root / name).read_text())
