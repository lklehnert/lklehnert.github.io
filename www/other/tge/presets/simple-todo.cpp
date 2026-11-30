#include "HVIP.h"

namespace {

struct TodoItem {
    int id;
    bool checked;
    char text[256];
    wrapper<WebBrowserHTMLElement> row;
    wrapper<WebBrowserHTMLInputElement> checkbox;
    wrapper<WebBrowserHTMLElement> label;
    wrapper<WebBrowserHTMLButtonElement> remove_button;
};

wrapper<WebBrowserDocument> g_document;
wrapper<WebBrowserHTMLElement> g_body;
wrapper<WebBrowserHTMLElement> g_app;
wrapper<WebBrowserHTMLFormElement> g_form;
wrapper<WebBrowserHTMLInputElement> g_input;
wrapper<WebBrowserHTMLButtonElement> g_add_button;
wrapper<WebBrowserHTMLUListElement> g_list;
wrapper<WebBrowserStorage> g_local_storage;

int g_next_id = 1;
TodoItem g_items[64] = {};
int g_item_count = 0;

char const* STORAGE_IDS_KEY = "simple-todo:ids";
char const* STORAGE_NEXT_ID_KEY = "simple-todo:next-id";
char const* STORAGE_ITEM_KEY_PREFIX = "simple-todo:item:";
char const* STORAGE_ITEM_TEXT_SUFFIX = ":text";
char const* STORAGE_ITEM_CHECKED_SUFFIX = ":checked";

void on_add_click(WebBrowserEvent*);
void on_form_submit(WebBrowserEvent*);
void on_item_toggle_click(WebBrowserEvent*);
void on_item_remove_click(WebBrowserEvent*);
bool restore_items_from_local_storage();
void persist_items_to_local_storage();
void int_to_cstr(int value, char* out, int out_capacity);

bool is_ok(int32_t status)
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

    int32_t length = -1;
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

template<typename Raw>
int32_t set_attribute(wrapper<Raw> const& element, char const* name, char const* value)
{
    auto name_string = tge::make_string(name);
    auto value_string = tge::make_string(value);
    if (!name_string.is_valid() || !value_string.is_valid())
        return -1;
    return element->set_attribute(&name_string, &value_string);
}

template<typename Raw>
int32_t remove_attribute(wrapper<Raw> const& element, char const* name)
{
    auto name_string = tge::make_string(name);
    if (!name_string.is_valid())
        return -1;
    return element->remove_attribute(&name_string);
}

template<typename Raw>
int32_t set_text_content(wrapper<Raw> const& element, char const* text)
{
    auto text_string = tge::make_string(text);
    if (!text_string.is_valid())
        return -1;
    return element->set_text_content(&text_string);
}

template<typename Raw>
int32_t add_event_listener(wrapper<Raw> const& target, char const* type, WebBrowserEventListenerCallback callback)
{
    auto type_string = tge::make_string(type);
    if (!type_string.is_valid())
        return -1;
    return target->add_event_listener(&type_string, callback);
}

int32_t storage_set_item(char const* key, char const* value)
{
    auto key_string = tge::make_string(key);
    auto value_string = tge::make_string(value);
    if (!key_string.is_valid() || !value_string.is_valid())
        return -1;
    return g_local_storage->set_item(&key_string, &value_string);
}

int32_t storage_remove_item(char const* key)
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
    int i = 0;
    while (a[i] != '\0' && b[i] != '\0') {
        if (a[i] != b[i])
            return false;
        ++i;
    }
    return a[i] == '\0' && b[i] == '\0';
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
    if (out_length >= out_capacity)
        return false;

    int suffix_index = 0;
    while (suffix[suffix_index] != '\0') {
        if (out_length >= out_capacity - 1)
            return false;
        out[out_length++] = suffix[suffix_index++];
    }

    out[out_length] = '\0';
    return true;
}

bool cstr_to_positive_int(char const* text, int& out_value)
{
    if (!text || text[0] == '\0')
        return false;

    int value = 0;
    int index = 0;
    while (text[index] != '\0') {
        auto ch = text[index];
        if (ch < '0' || ch > '9')
            return false;

        auto digit = ch - '0';
        if (value > 214748364 || (value == 214748364 && digit > 7))
            return false;
        value = (value * 10) + digit;
        ++index;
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
            current_value = (current_value * 10) + digit;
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
    int n = 0;
    while (value > 0 && n < 15) {
        tmp[n++] = static_cast<char>('0' + (value % 10));
        value /= 10;
    }

    int out_index = 0;
    for (int i = n - 1; i >= 0 && out_index < out_capacity - 1; --i)
        out[out_index++] = tmp[i];
    out[out_index] = '\0';
}

template<typename Raw>
wrapper<Raw> create_element(wrapper<WebBrowserDocument> const& document, char const* tag_name)
{
    if (!document.is_valid())
        return {};

    auto tag_name_string = tge::make_string(tag_name);
    if (!tag_name_string.is_valid())
        return {};

    auto element_result = document->create_element(&tag_name_string);
    if (!element_result.ok())
        return {};

    auto element = element_result.value();
    return wrapper<Raw>(tge::util::cast<Raw>(element.take()));
}

template<typename Parent, typename Child>
int32_t append_child(wrapper<Parent> const& parent, wrapper<Child> const& child)
{
    auto appended_child = parent->append_child(&child);
    return appended_child.status();
}

template<typename Raw>
void set_style(wrapper<Raw> const& element, char const* property, char const* value)
{
    if (!element.is_valid())
        return;

    auto property_string = tge::make_string(property);
    auto value_string = tge::make_string(value);
    if (!property_string.is_valid() || !value_string.is_valid())
        return;

    auto style_result = element->style();
    if (!style_result.ok())
        return;

    auto style = style_result.value();
    (void)style->set_property(&property_string, &value_string);
}

bool read_form_value(wrapper<WebBrowserHTMLFormElement> const& form, char const* key, char* out, int out_capacity)
{
    if (!form.is_valid() || !key || !out || out_capacity <= 0)
        return false;

    out[0] = '\0';

    auto form_data = wrapper<WebBrowserFormData>::construct(&form, nullptr);
    if (!form_data.is_valid())
        return false;

    auto key_string = tge::make_string(key);
    if (!key_string.is_valid())
        return false;

    auto value_result = form_data->get(&key_string);
    if (!value_result.ok())
        return false;
    auto value = value_result.value();
    return copy_browser_string(value, out, out_capacity);
}

TodoItem* find_item_from_current_target(wrapper<WebBrowserEvent> const& event)
{
    auto current_target_result = event->current_target();
    if (!current_target_result.ok())
        return nullptr;

    auto current_target_object = current_target_result.value();
    if (!current_target_object.is_valid())
        return nullptr;

    auto current_target = wrapper<WebBrowserElement>(tge::util::cast<WebBrowserElement>(current_target_object.take()));
    for (int i = 0; i < g_item_count; ++i) {
        if (g_items[i].checkbox.$.handle == current_target.$.handle)
            return &g_items[i];
        if (g_items[i].remove_button.$.handle == current_target.$.handle)
            return &g_items[i];
    }
    return nullptr;
}

void apply_item_checked_style(TodoItem& item, bool checked)
{
    if (checked) {
        set_style(item.label, "text-decoration", "line-through");
    } else {
        set_style(item.label, "text-decoration", "none");
    }
}

bool append_item(char const* text, bool checked = false, int id_override = 0)
{
    if (!g_document.is_valid() || g_item_count >= 64 || !text || tge::util::strlen(text) == 0)
        return false;

    TodoItem item {};
    if (id_override > 0) {
        item.id = id_override;
        if (id_override >= g_next_id)
            g_next_id = id_override + 1;
    } else {
        item.id = g_next_id++;
    }
    item.checked = checked;
    copy_cstr(text, item.text, sizeof(item.text));

    item.row = create_element<WebBrowserHTMLElement>(g_document, "li");
    if (!item.row.is_valid())
        return false;

    item.checkbox = create_element<WebBrowserHTMLInputElement>(g_document, "input");
    if (!item.checkbox.is_valid())
        return false;

    item.label = create_element<WebBrowserHTMLElement>(g_document, "span");
    if (!item.label.is_valid())
        return false;

    item.remove_button = create_element<WebBrowserHTMLButtonElement>(g_document, "button");
    if (!item.remove_button.is_valid())
        return false;

    (void)set_text_content(item.label, text);
    (void)set_text_content(item.remove_button, "Remove");
    (void)set_attribute(item.checkbox, "type", "checkbox");
    if (item.checked)
        (void)set_attribute(item.checkbox, "checked", "checked");

    char id_text[16] = {};
    int_to_cstr(item.id, id_text, sizeof(id_text));
    (void)set_attribute(item.checkbox, "data-item-id", id_text);
    (void)set_attribute(item.remove_button, "data-item-id", id_text);

    set_style(item.row, "display", "flex");
    set_style(item.row, "gap", "8px");
    set_style(item.row, "align-items", "center");
    set_style(item.row, "padding", "6px 0");
    set_style(item.label, "flex", "1");
    apply_item_checked_style(item, item.checked);

    (void)append_child(item.row, item.checkbox);
    (void)append_child(item.row, item.label);
    (void)append_child(item.row, item.remove_button);
    (void)append_child(g_list, item.row);

    (void)add_event_listener(item.checkbox, "click", on_item_toggle_click);
    (void)add_event_listener(item.remove_button, "click", on_item_remove_click);

    g_items[g_item_count++] = tge::util::move(item);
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

        if (!append_item(text_value, checked, id))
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
    if (!read_form_value(g_form, "task", text, sizeof(text)))
        return false;
    if (tge::util::strlen(text) == 0)
        return false;

    if (!append_item(text))
        return false;

    (void)set_attribute(g_input, "value", "");
    (void)g_form->reset();
    persist_items_to_local_storage();
    return true;
}

void remove_item_by_id(int id)
{
    for (int i = 0; i < g_item_count; ++i) {
        if (g_items[i].id != id)
            continue;

        (void)g_items[i].row->remove();
        for (int j = i; j + 1 < g_item_count; ++j)
            g_items[j] = tge::util::move(g_items[j + 1]);
        g_items[g_item_count - 1] = TodoItem {};
        --g_item_count;
        persist_items_to_local_storage();
        return;
    }
}

void on_add_click(WebBrowserEvent*)
{
    (void)add_item_from_form();
}

void on_form_submit(WebBrowserEvent* raw_event)
{
    if (raw_event) {
        auto event = wrapper<WebBrowserEvent>(*raw_event);
        (void)event->prevent_default();
    }
    (void)add_item_from_form();
}

void on_item_toggle_click(WebBrowserEvent* raw_event)
{
    if (!raw_event)
        return;

    auto event = wrapper<WebBrowserEvent>(*raw_event);
    auto* item = find_item_from_current_target(event);
    if (!item)
        return;

    item->checked = !item->checked;
    if (item->checked) {
        (void)set_attribute(item->checkbox, "checked", "checked");
    } else {
        (void)remove_attribute(item->checkbox, "checked");
    }
    apply_item_checked_style(*item, item->checked);
    persist_items_to_local_storage();
}

void on_item_remove_click(WebBrowserEvent* raw_event)
{
    if (!raw_event)
        return;

    auto event = wrapper<WebBrowserEvent>(*raw_event);
    auto* item = find_item_from_current_target(event);
    if (!item)
        return;
    remove_item_by_id(item->id);
}

}

extern "C" void _start()
{
    g_document = tge::document();
    if (!g_document.is_valid())
        return;

    auto body_result = g_document->body();
    if (!body_result.ok())
        return;
    g_body = body_result.value();
    if (!g_body.is_valid())
        return;

    g_app = create_element<WebBrowserHTMLElement>(g_document, "div");
    if (!g_app.is_valid())
        return;

    auto title = create_element<WebBrowserHTMLElement>(g_document, "h1");
    if (!title.is_valid())
        return;
    (void)set_text_content(title, "Simple Todo");

    g_form = create_element<WebBrowserHTMLFormElement>(g_document, "form");
    if (!g_form.is_valid())
        return;

    g_input = create_element<WebBrowserHTMLInputElement>(g_document, "input");
    if (!g_input.is_valid())
        return;
    (void)set_attribute(g_input, "type", "text");
    (void)set_attribute(g_input, "name", "task");
    (void)set_attribute(g_input, "value", "");
    (void)set_attribute(g_input, "placeholder", "Add a task");

    g_add_button = create_element<WebBrowserHTMLButtonElement>(g_document, "button");
    if (!g_add_button.is_valid())
        return;
    (void)set_attribute(g_add_button, "type", "button");
    (void)set_text_content(g_add_button, "Add");

    g_list = create_element<WebBrowserHTMLUListElement>(g_document, "ul");
    if (!g_list.is_valid())
        return;

    g_local_storage = tge::local_storage();

    set_style(g_body, "font-family", "sans-serif");
    set_style(g_body, "margin", "0");
    set_style(g_body, "padding", "24px");
    set_style(g_body, "display", "flex");
    set_style(g_body, "justify-content", "center");

    set_style(g_app, "width", "100%");
    set_style(g_app, "max-width", "520px");
    set_style(g_app, "padding", "16px");
    set_style(g_app, "border", "1px solid #d5d5d5");
    set_style(g_app, "border-radius", "8px");

    set_style(title, "margin", "0 0 12px 0");

    set_style(g_form, "display", "flex");
    set_style(g_form, "gap", "8px");
    set_style(g_form, "margin-bottom", "12px");

    set_style(g_input, "flex", "1");
    set_style(g_input, "padding", "8px");

    set_style(g_add_button, "padding", "8px 12px");

    set_style(g_list, "list-style", "none");
    set_style(g_list, "padding", "0");
    set_style(g_list, "margin", "0");

    (void)append_child(g_form, g_input);
    (void)append_child(g_form, g_add_button);
    (void)append_child(g_app, title);
    (void)append_child(g_app, g_form);
    (void)append_child(g_app, g_list);
    (void)append_child(g_body, g_app);

    auto restored = restore_items_from_local_storage();
    if (!restored) {
        (void)append_item("Buy milk");
        (void)append_item("Finish report");
        persist_items_to_local_storage();
    }

    (void)add_event_listener(g_form, "submit", on_form_submit);
    (void)add_event_listener(g_add_button, "click", on_add_click);
}
