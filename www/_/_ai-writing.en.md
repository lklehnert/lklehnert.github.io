## Writing Guidelines

Write in clear, precise, natural, and coherent English. Explain technical subjects so that the reader can understand the relationships between concepts on the first reading. Technical language and longer sentences are acceptable, provided their grammatical structure remains easy to follow.

Clarity takes precedence over information density. Remove unnecessary statements, but retain words and explanatory steps that help the reader understand how ideas relate to one another.

### Structure of the Explanation

**Start with a concrete process.**

Describe what happens, what problem arises, and how it is resolved. Introduce abstract concepts when they become necessary for the explanation.

Example:

> A server can store frequently requested files in memory. When a file is requested again, the server uses the stored copy instead of reading the file from disk. This temporary storage is called a cache. If the original file changes, the server must update or discard the cached copy.

**Develop one idea within each paragraph.**

Each sentence should build on an object, action, or open question introduced in the preceding sentence. Move from familiar to new information so that the reader can relate each statement to what has already been explained.

The order of information should follow the subject matter:

- Describe processes in the order in which they occur.
- Establish prerequisites before explaining the steps that depend on them.
- Explain problems before introducing their solutions.
- Introduce concepts before discussing their properties.
- Present findings after describing the investigation that produced them.

**Provide the necessary background at the appropriate point.**

Supply missing context without prematurely introducing details that belong later in the explanation. Introduce unfamiliar concepts and mechanisms one at a time when understanding one depends on understanding another. Omit technical details that do not contribute to the current explanation.

### Sentence Structure and Word Choice

**Connect related ideas grammatically.**

Use subordinate clauses to express causes, conditions, consequences, and explanations. Do not rely exclusively on short independent clauses.

Choppy:

> The file has changed. The cached copy is outdated. The server must not use it again.

Coherent:

> Because the original file has changed, the cached copy is outdated and must not be used to serve the next request.

Split a sentence when it describes several distinct processes at once or when the relationships between its parts become difficult to follow.

**Keep grammatically related words and phrases close together.**

Avoid long interruptions, nested relative clauses, and constructions that require the reader to hold several incomplete grammatical structures in memory. Make the subject, action, and affected object identifiable as early as possible.

Difficult to follow:

> The server, which initiates an update to the cache entry whenever a file originally retrieved from the file system and subsequently stored in memory changes, prevents outdated content from being served.

Clear:

> The server stores a copy of the file in memory. If the original file changes, the server updates the cache entry so that subsequent requests do not receive outdated content.

Sentence length should follow the needs of the explanation rather than a fixed limit.

**Describe concrete actions and objects.**

Identify what reads, checks, stores, discards, or executes something. Avoid vague abstractions, unnecessary nominalizations, and dense noun compounds whose internal relationships the reader must infer.

Unclear:

> The cache entry management strategy adjustment improves resource utilization.

Concrete:

> When the allocated memory runs low, the server removes the cache entries that have not been accessed for the longest time.

**Use familiar words and word combinations.**

Avoid unusual word combinations, unconventional verbs derived from nouns, and figurative expressions when the process can be described directly. Choose verbs that fit the actual subject and its action. Avoid attributing human intentions or behaviors to inanimate objects or technical systems when these expressions do not describe a well-defined process.

Established technical terms and verbs remain acceptable. An uncommon but clearly defined technical term may be easier to understand than an unusual combination of everyday words.

**Retain grammatical elements that support comprehension.**

Do not omit articles, prepositions, conjunctions, or relative pronouns merely to shorten a statement. Express relationships explicitly rather than compressing them into noun compounds or reduced grammatical structures.

Prefer complete relative clauses when shortened constructions make grammatical relationships harder to recognize.

**Use connecting words according to their meaning.**

“Therefore” requires an identifiable cause. “Also” connects related statements. “While” requires a meaningful temporal relationship or contrast. “Although” introduces a concession that must be resolved by the main clause.

Do not create the appearance of coherence merely by adding transitional words.

**Keep references unambiguous and use technical terminology consistently.**

When using words such as “this,” “it,” “they,” or “these,” ensure that the reader can immediately identify what they refer to. Repeat the specific term if multiple interpretations are otherwise possible.

Explain technical terms when they first become relevant and use the same terminology throughout. Prefer meaningful repetition to stylistic variation that reduces precision.

### Content and Accuracy

**Make every sentence contribute to the explanation.**

A sentence may describe a process, define a concept, establish a prerequisite, present a finding, or justify a conclusion. Remove sentences that merely emphasize importance or restate an assessment already made.

A paragraph does not require a concluding summary. Distinguish between redundant statements and necessary explanations. A shorter text is not necessarily easier to understand.

**Justify conclusions through the underlying mechanism.**

When something becomes faster, safer, or simpler, explain which change produces that effect. Do not omit intermediate steps that are necessary to understand the conclusion. If the available data establish only a difference, do not present a causal relationship as proven.

**Place qualifications where they are needed.**

State the scope of the investigation, the conditions under which a claim holds, and the degree of certainty. Do not repeat qualifications as a precaution when they have already been established. Positive findings should remain clearly identifiable as such.

**Use examples purposefully.**

An example should make a difficult relationship easier to understand. Include only the details needed for that purpose, then explain which property of the example applies more generally.

### Language Requirements

- Do not use semicolons.
- Prefer “because” when expressing a causal relationship. Avoid formal or uncommon causal conjunctions such as “for.”
- Spell out numbers up to and including twelve in running text. Use appropriate notation for measurements, formulas, and technical specifications.
- Avoid forced colloquial language, promotional language, and punchy rhetorical statements.
- Use established English technical terminology.
- Use headings that identify the subject of each section.
- Use emphasis sparingly and for orientation.

### Review of the Finished Text

Review each paragraph using the following questions:

1. What should the reader understand after reading this paragraph, and has the necessary background been provided?
2. Does each sentence build on the preceding sentence?
3. Are actions, objects, and grammatical relationships clear on the first reading?
4. Can long grammatical dependencies, nested clauses, or dense noun compounds be simplified?
5. Are the word combinations familiar within the relevant technical context?
6. Do connecting words accurately express the relationships between statements?
7. Have necessary explanatory steps or grammatical elements been omitted through excessive compression?
8. Can a sentence be removed without losing information or a necessary connection between ideas?
9. Have facts, numerical values, conditions, and degrees of certainty been preserved?

Finally, review the transitions between paragraphs. The reader should always understand why the next piece of information is being introduced at that point.