#include "HVIP.react.h"

namespace {

struct TodoItem {
    int id;
    bool checked;
    char text[256];
};

TodoItem g_items[64] = {};
int g_item_count = 0;
int g_next_id = 1;

wrapper<WebBrowserStorage> g_local_storage;

char g_render_id_text[64][16] = {};
char g_summary_text[64] = {};

char const* STORAGE_IDS_KEY = "simple-todo-react:ids";
char const* STORAGE_NEXT_ID_KEY = "simple-todo-react:next-id";
char const* STORAGE_ITEM_KEY_PREFIX = "simple-todo-react:item:";
char const* STORAGE_ITEM_TEXT_SUFFIX = ":text";
char const* STORAGE_ITEM_CHECKED_SUFFIX = ":checked";

bool is_ok(i32 status)
{
    return status == 0;
}

bool copy_browser_string(wrapper<WebBrowserString> const& string, char* out, int out_capacity, bool* found = nullptr)
{
    if (found)
        *found = false;
    if (!out || out_capacity <= 0)
        return false;

    out[0] = '\0';
    if (!string.is_valid())
        return true;

    i32 length = -1;
    auto status = tge::copy_string_to_buffer(&string, out, static_cast<u32>(out_capacity - 1), &length);
    if (!is_ok(status))
        return false;

    if (length < 0)
        return true;
    if (found)
        *found = true;
    if (length >= out_capacity)
        length = out_capacity - 1;
    out[length] = '\0';
    return true;
}

i32 storage_set_item(char const* key, char const* value)
{
    auto key_string = tge::make_string(key);
    auto value_string = tge::make_string(value);
    if (!key_string.is_valid() || !value_string.is_valid())
        return -1;
    return g_local_storage->set_item(&key_string, &value_string);
}

i32 storage_remove_item(char const* key)
{
    auto key_string = tge::make_string(key);
    if (!key_string.is_valid())
        return -1;
    return g_local_storage->remove_item(&key_string);
}

bool cstr_eq(char const* a, char const* b)
{
    if (!a || !b)
        return false;
    int index = 0;
    while (a[index] != '\0' && b[index] != '\0') {
        if (a[index] != b[index])
            return false;
        ++index;
    }
    return a[index] == '\0' && b[index] == '\0';
}

void copy_cstr(char const* source, char* out, int out_capacity)
{
    if (!out || out_capacity <= 0)
        return;

    out[0] = '\0';
    if (!source)
        return;

    int index = 0;
    while (source[index] != '\0' && index < out_capacity - 1) {
        out[index] = source[index];
        ++index;
    }
    out[index] = '\0';
}

bool append_cstr(char* out, int out_capacity, char const* suffix)
{
    if (!out || out_capacity <= 0 || !suffix)
        return false;

    auto out_length = tge::util::strlen(out);
    if (out_length >= static_cast<usize>(out_capacity))
        return false;

    int suffix_index = 0;
    while (suffix[suffix_index] != '\0') {
        if (out_length >= static_cast<usize>(out_capacity - 1))
            return false;
        out[out_length++] = suffix[suffix_index++];
    }

    out[out_length] = '\0';
    return true;
}

void int_to_cstr(int value, char* out, int out_capacity)
{
    if (!out || out_capacity <= 1)
        return;

    if (value <= 0) {
        out[0] = '0';
        out[1] = '\0';
        return;
    }

    char tmp[16] = {};
    int count = 0;
    while (value > 0 && count < 15) {
        tmp[count++] = static_cast<char>('0' + (value % 10));
        value /= 10;
    }

    int out_index = 0;
    for (int i = count - 1; i >= 0 && out_index < out_capacity - 1; --i)
        out[out_index++] = tmp[i];
    out[out_index] = '\0';
}

bool cstr_to_positive_int(char const* text, int& out_value)
{
    if (!text || text[0] == '\0')
        return false;

    int value = 0;
    for (int index = 0; text[index] != '\0'; ++index) {
        auto ch = text[index];
        if (ch < '0' || ch > '9')
            return false;
        auto digit = ch - '0';
        if (value > 214748364 || (value == 214748364 && digit > 7))
            return false;
        value = value * 10 + digit;
    }

    if (value <= 0)
        return false;
    out_value = value;
    return true;
}

int parse_id_list(char const* text, int* out_ids, int out_capacity)
{
    if (!text || !out_ids || out_capacity <= 0)
        return 0;

    int count = 0;
    int current_value = 0;
    bool in_token = false;
    bool token_is_valid = true;

    for (int index = 0;; ++index) {
        auto ch = text[index];
        if (ch >= '0' && ch <= '9') {
            if (!in_token) {
                in_token = true;
                current_value = 0;
                token_is_valid = true;
            }
            auto digit = ch - '0';
            if (current_value > 214748364 || (current_value == 214748364 && digit > 7)) {
                token_is_valid = false;
                continue;
            }
            current_value = current_value * 10 + digit;
            continue;
        }

        if (ch == ',' || ch == '\0') {
            if (in_token && token_is_valid && current_value > 0 && count < out_capacity)
                out_ids[count++] = current_value;
            in_token = false;
            current_value = 0;
            token_is_valid = true;
            if (ch == '\0')
                break;
            continue;
        }

        if (in_token)
            token_is_valid = false;
    }

    return count;
}

bool build_item_storage_key(int id, char const* suffix, char* out, int out_capacity)
{
    if (!suffix || !out || out_capacity <= 0)
        return false;

    out[0] = '\0';
    if (!append_cstr(out, out_capacity, STORAGE_ITEM_KEY_PREFIX))
        return false;

    char id_text[16] = {};
    int_to_cstr(id, id_text, sizeof(id_text));
    if (!append_cstr(out, out_capacity, id_text))
        return false;

    return append_cstr(out, out_capacity, suffix);
}

bool contains_item_id(int id)
{
    for (int i = 0; i < g_item_count; ++i) {
        if (g_items[i].id == id)
            return true;
    }
    return false;
}

void build_ids_list(char* out, int out_capacity)
{
    if (!out || out_capacity <= 0)
        return;

    out[0] = '\0';
    for (int i = 0; i < g_item_count; ++i) {
        if (i > 0 && !append_cstr(out, out_capacity, ","))
            return;
        char id_text[16] = {};
        int_to_cstr(g_items[i].id, id_text, sizeof(id_text));
        if (!append_cstr(out, out_capacity, id_text))
            return;
    }
}

bool read_local_storage_value(char const* key, char* out, int out_capacity, bool* found = nullptr)
{
    if (found)
        *found = false;
    if (!g_local_storage.is_valid() || !key || !out || out_capacity <= 0)
        return false;

    auto key_string = tge::make_string(key);
    if (!key_string.is_valid())
        return false;

    auto value_result = g_local_storage->get_item(&key_string);
    if (!value_result.ok())
        return false;
    auto value = value_result.value();
    return copy_browser_string(value, out, out_capacity, found);
}

bool read_form_value(char* out, int out_capacity)
{
    auto document = tge::document();
    if (!document.is_valid() || !out || out_capacity <= 0)
        return false;

    auto form_id = tge::make_string("todo-react-form");
    if (!form_id.is_valid())
        return false;

    auto form_element_result = document->get_element_by_id(&form_id);
    if (!form_element_result.ok())
        return false;
    auto form_element = form_element_result.value();
    if (!form_element.is_valid())
        return false;

    auto form = wrapper<WebBrowserHTMLFormElement>(tge::util::cast<WebBrowserHTMLFormElement>(form_element.take()));
    auto form_data = wrapper<WebBrowserFormData>::construct(&form, nullptr);
    if (!form_data.is_valid())
        return false;

    auto key = tge::make_string("task");
    if (!key.is_valid())
        return false;

    auto value_result = form_data->get(&key);
    if (!value_result.ok())
        return false;
    auto value = value_result.value();
    return copy_browser_string(value, out, out_capacity);
}

void reset_form()
{
    auto document = tge::document();
    if (!document.is_valid())
        return;
    auto form_id = tge::make_string("todo-react-form");
    if (!form_id.is_valid())
        return;
    auto form_element_result = document->get_element_by_id(&form_id);
    if (!form_element_result.ok())
        return;
    auto form_element = form_element_result.value();
    auto form = wrapper<WebBrowserHTMLFormElement>(tge::util::cast<WebBrowserHTMLFormElement>(form_element.take()));
    if (form.is_valid())
        (void)form->reset();
}

bool append_item_data(char const* text, bool checked = false, int id_override = 0)
{
    if (g_item_count >= 64 || !text || tge::util::strlen(text) == 0)
        return false;

    auto& item = g_items[g_item_count];
    item = {};
    if (id_override > 0) {
        item.id = id_override;
        if (id_override >= g_next_id)
            g_next_id = id_override + 1;
    } else {
        item.id = g_next_id++;
    }
    item.checked = checked;
    copy_cstr(text, item.text, sizeof(item.text));
    ++g_item_count;
    return true;
}

void persist_items_to_local_storage()
{
    if (!g_local_storage.is_valid())
        return;

    char previous_ids_text[1024] = {};
    bool previous_ids_found = false;
    if (!read_local_storage_value(STORAGE_IDS_KEY, previous_ids_text, sizeof(previous_ids_text), &previous_ids_found))
        return;

    int previous_ids[64] = {};
    int previous_count = previous_ids_found ? parse_id_list(previous_ids_text, previous_ids, 64) : 0;
    for (int i = 0; i < previous_count; ++i) {
        auto old_id = previous_ids[i];
        if (contains_item_id(old_id))
            continue;

        char key[64] = {};
        if (build_item_storage_key(old_id, STORAGE_ITEM_TEXT_SUFFIX, key, sizeof(key)))
            (void)storage_remove_item(key);
        if (build_item_storage_key(old_id, STORAGE_ITEM_CHECKED_SUFFIX, key, sizeof(key)))
            (void)storage_remove_item(key);
    }

    char ids_text[1024] = {};
    build_ids_list(ids_text, sizeof(ids_text));
    (void)storage_set_item(STORAGE_IDS_KEY, ids_text);

    char next_id_text[16] = {};
    int_to_cstr(g_next_id, next_id_text, sizeof(next_id_text));
    (void)storage_set_item(STORAGE_NEXT_ID_KEY, next_id_text);

    for (int i = 0; i < g_item_count; ++i) {
        char key[64] = {};
        if (build_item_storage_key(g_items[i].id, STORAGE_ITEM_TEXT_SUFFIX, key, sizeof(key)))
            (void)storage_set_item(key, g_items[i].text);
        if (build_item_storage_key(g_items[i].id, STORAGE_ITEM_CHECKED_SUFFIX, key, sizeof(key)))
            (void)storage_set_item(key, g_items[i].checked ? "1" : "0");
    }
}

bool restore_items_from_local_storage()
{
    if (!g_local_storage.is_valid())
        return false;

    char ids_text[1024] = {};
    bool ids_found = false;
    if (!read_local_storage_value(STORAGE_IDS_KEY, ids_text, sizeof(ids_text), &ids_found))
        return false;

    char next_id_text[32] = {};
    bool next_id_found = false;
    if (!read_local_storage_value(STORAGE_NEXT_ID_KEY, next_id_text, sizeof(next_id_text), &next_id_found))
        return false;

    if (!ids_found && !next_id_found)
        return false;

    if (next_id_found) {
        int restored_next_id = 0;
        if (cstr_to_positive_int(next_id_text, restored_next_id))
            g_next_id = restored_next_id;
    }

    int parsed_ids[64] = {};
    int parsed_count = ids_found ? parse_id_list(ids_text, parsed_ids, 64) : 0;
    int max_loaded_id = 0;

    for (int i = 0; i < parsed_count; ++i) {
        auto id = parsed_ids[i];
        if (id <= 0)
            continue;

        char text_key[64] = {};
        if (!build_item_storage_key(id, STORAGE_ITEM_TEXT_SUFFIX, text_key, sizeof(text_key)))
            continue;

        char text_value[256] = {};
        bool text_found = false;
        if (!read_local_storage_value(text_key, text_value, sizeof(text_value), &text_found) || !text_found)
            continue;
        if (tge::util::strlen(text_value) == 0)
            continue;

        bool checked = false;
        char checked_key[64] = {};
        if (build_item_storage_key(id, STORAGE_ITEM_CHECKED_SUFFIX, checked_key, sizeof(checked_key))) {
            char checked_value[8] = {};
            bool checked_found = false;
            if (read_local_storage_value(checked_key, checked_value, sizeof(checked_value), &checked_found) && checked_found)
                checked = cstr_eq(checked_value, "1");
        }

        if (!append_item_data(text_value, checked, id))
            continue;
        if (id > max_loaded_id)
            max_loaded_id = id;
    }

    if (g_next_id <= max_loaded_id)
        g_next_id = max_loaded_id + 1;
    return true;
}

bool add_item_from_form()
{
    char text[256] = {};
    if (!read_form_value(text, sizeof(text)))
        return false;
    if (!append_item_data(text))
        return false;
    reset_form();
    return true;
}

bool remove_item_by_id(int id)
{
    for (int i = 0; i < g_item_count; ++i) {
        if (g_items[i].id != id)
            continue;

        for (int j = i; j + 1 < g_item_count; ++j)
            g_items[j] = g_items[j + 1];
        g_items[g_item_count - 1] = {};
        --g_item_count;
        return true;
    }
    return false;
}

bool toggle_item_by_id(int id)
{
    for (int i = 0; i < g_item_count; ++i) {
        if (g_items[i].id != id)
            continue;
        g_items[i].checked = !g_items[i].checked;
        return true;
    }
    return false;
}

int active_item_count()
{
    int count = 0;
    for (int i = 0; i < g_item_count; ++i) {
        if (!g_items[i].checked)
            ++count;
    }
    return count;
}

REACT_COMPONENT(TodoItemView, int index, tge::react::state<i32> version)
{
    using namespace tge::react;

    auto& item = g_items[index];
    auto item_id = item.id;
    int_to_cstr(item.id, g_render_id_text[index], sizeof(g_render_id_text[index]));

    auto* checkbox = item.checked
        ? input(attr("type", "checkbox"), attr("checked", "checked"), on_click([version, item_id](WebBrowserEvent*) {
            if (toggle_item_by_id(item_id))
                version.set(version.get() + 1);
        }))
        : input(attr("type", "checkbox"), on_click([version, item_id](WebBrowserEvent*) {
            if (toggle_item_by_id(item_id))
                version.set(version.get() + 1);
        }));

    return li(
        style("display:flex;gap:8px;align-items:center;padding:6px 0"),
        checkbox,
        span(style(item.checked ? "flex:1;text-decoration:line-through" : "flex:1;text-decoration:none"), item.text),
        button(attr("type", "button"), on_click([version, item_id](WebBrowserEvent*) {
            if (remove_item_by_id(item_id))
                version.set(version.get() + 1);
        }), "Remove"));
}

REACT_COMPONENT(App)
{
    using namespace tge::react;

    auto version = use_state<i32>(0);

    use_effect([&] {
        persist_items_to_local_storage();
    }, deps(version.get()));

    auto& active_count = use_memo<i32>([&] {
        return active_item_count();
    }, deps(version.get()));

    tge::util::snprintf(g_summary_text, sizeof(g_summary_text), "%d open / %d total", active_count, g_item_count);

    auto* list = ul(style("list-style:none;padding:0;margin:0"));
    for (int i = 0; i < g_item_count; ++i)
        append(list, TodoItemView(i, version));

    return div(
        id("simple-todo-react"),
        style("width:100%;max-width:520px;padding:16px;border:1px solid #d5d5d5;border-radius:8px"),
        h1(style("margin:0 0 12px 0"), "Simple Todo"),
        form(id("todo-react-form"), on_submit([version](WebBrowserEvent* raw_event) {
            if (raw_event) {
                auto event = wrapper<WebBrowserEvent>(*raw_event);
                (void)event->prevent_default();
            }
            if (add_item_from_form())
                version.set(version.get() + 1);
        }), style("display:flex;gap:8px;margin-bottom:12px"),
            input(attr("type", "text"), attr("name", "task"), attr("value", ""), attr("placeholder", "Add a task"), style("flex:1;padding:8px")),
            button(attr("type", "button"), on_click([version](WebBrowserEvent*) {
                if (add_item_from_form())
                    version.set(version.get() + 1);
            }), style("padding:8px 12px"), "Add")),
        tge::react::p(style("margin:0 0 12px 0;color:#555"), g_summary_text),
        list);
}

void style_body()
{
    auto document = tge::document();
    if (!document.is_valid())
        return;
    auto body_result = document->body();
    if (!body_result.ok())
        return;
    auto body = body_result.value();
    if (!body.is_valid())
        return;
    auto name = tge::make_string("style");
    auto value = tge::make_string("font-family:sans-serif;margin:0;padding:24px;display:flex;justify-content:center");
    if (!name.is_valid() || !value.is_valid())
        return;
    (void)body->set_attribute(&name, &value);
}

}

extern "C" void _start()
{
    style_body();
    g_local_storage = tge::local_storage();

    auto restored = restore_items_from_local_storage();
    if (!restored) {
        (void)append_item_data("Buy milk");
        (void)append_item_data("Finish report");
    }

    (void)tge::react::mount_to_body(App);
}
