#pragma once
#include "reference-methods.h"

extern "C" i32 tge_externref_invoke0(u32, u32, void*, void*, void*, u32*);
extern "C" i32 tge_externref_invoke1(u32, u32, void*, void*, void*, u32, u32*);
extern "C" void tge_externref_clear_ref(u32);
#if TGE_SHOWCASE_ABI == 4
extern "C" __attribute__((import_module("tge-externref-dynamic-custom"), import_name("import")))
u32 tge_showcase_resolve(char const*);
#endif

namespace tge {
struct ref;
template<typename T> struct result {
    i32 status;
    T object;
    bool is_error() const { return status != 0; }
    T value() const { return object; }
};
struct string_arg {
    u32 data;
    i32 length;
    string_arg(char const* text) : data(static_cast<u32>(reinterpret_cast<uptr>(text))),
        length(text ? static_cast<i32>(util::strlen(text)) : -1) {}
};
inline u32 resolve(u32 receiver, u32 selector) {
#if TGE_SHOWCASE_ABI == 4
    if (!receiver) return selector; // The Window singleton is not a method token.
    auto* name = showcase_method_name(selector);
    return name ? tge_showcase_resolve(name) : 0;
#else
    (void)receiver;
    return selector;
#endif
}

// These lightweight references are held by the Wasm adapter until release()
// or until the preview is replaced. Copies refer to the same reference slot.
struct ref {
    u32 handle = 0;
    ref* operator->() { return this; }
    ref const* operator->() const { return this; }
    bool is_valid() const { return handle != 0; }
    void release() { if (handle) tge_externref_clear_ref(handle); handle = 0; }
    i32 call(u32 selector, void* args = nullptr, void* ret = nullptr, u32* out = nullptr) const {
        u32 error[2] = {};
        selector = resolve(handle, selector);
        if (!selector) return -8;
        auto status = tge_externref_invoke0(handle, selector, ret, error, args, out);
        return status ? status : static_cast<i32>(error[0]);
    }
    result<ref> get(u32 selector, void* args = nullptr) const {
        ref object;
        auto status = call(selector, args, nullptr, &object.handle);
        return { status, object };
    }
    result<ref> body() const { return get(SC_DOCUMENT_BODY); }
    result<ref> create_element(char const* tag) const {
        string_arg args[] = { tag, nullptr };
        return get(SC_DOCUMENT_CREATE_ELEMENT, args);
    }
    result<ref> create_text_node(char const* text) const {
        string_arg arg(text); return get(SC_DOCUMENT_CREATE_TEXT_NODE, &arg);
    }
    result<ref> get_element_by_id(char const* id) const {
        string_arg arg(id); return get(SC_DOCUMENT_GET_ELEMENT_BY_ID, &arg);
    }
    result<ref> query_selector(char const* query) const {
        string_arg arg(query); return get(SC_DOCUMENT_QUERY_SELECTOR, &arg);
    }
    i32 set_text_content(char const* text) const {
        string_arg arg(text); return call(SC_NODE_SET_TEXT_CONTENT, &arg);
    }
    result<ref> text_content() const { return get(SC_NODE_TEXT_CONTENT); }
    i32 set_inner_html(char const* html) const {
        string_arg arg(html); return call(SC_ELEMENT_SET_INNER_HTML, &arg);
    }
    i32 set_class_name(char const* name) const {
        string_arg arg(name); return call(SC_ELEMENT_SET_CLASS_NAME, &arg);
    }
    i32 set_attribute(char const* name, char const* value) const {
        string_arg args[] = { name, value }; return call(SC_ELEMENT_SET_ATTRIBUTE, args);
    }
    i32 remove() const { return call(SC_ELEMENT_REMOVE); }
    i32 append_child(ref const* child) const {
        u32 error[2] = {};
        auto selector = resolve(handle, SC_NODE_APPEND_CHILD);
        if (!selector) return -8;
        auto status = tge_externref_invoke1(handle, selector, nullptr, error, nullptr,
            child ? child->handle : 0, nullptr);
        return status ? status : static_cast<i32>(error[0]);
    }
    i32 log(char const* text) const {
        string_arg arg(text); return call(SC_CONSOLE_LOG, &arg);
    }
    i32 set_item(char const* key, char const* value) const {
        string_arg args[] = { key, value }; return call(SC_STORAGE_SET_ITEM, args);
    }
    result<ref> get_item(char const* key) const {
        string_arg arg(key); return get(SC_STORAGE_GET_ITEM, &arg);
    }
    i32 remove_item(char const* key) const {
        string_arg arg(key); return call(SC_STORAGE_REMOVE_ITEM, &arg);
    }
    result<i32> byte_length() const {
        i32 value = 0; auto status = call(SC_STRING_BYTE_LENGTH, nullptr, &value);
        return { status, value };
    }
    result<i32> byte_at(i32 index) const {
        i32 value = 0; auto status = call(SC_STRING_BYTE_AT, &index, &value);
        return { status, value };
    }
};
inline ref window() {
    ref object;
    tge_externref_invoke0(0, 1, nullptr, nullptr, nullptr, &object.handle);
    return object;
}
inline ref document() { auto w = window(); auto r = w.get(SC_WINDOW_DOCUMENT); w.release(); return r.value(); }
inline ref console() { auto w = window(); auto r = w.get(SC_WINDOW_CONSOLE); w.release(); return r.value(); }
inline ref local_storage() { auto w = window(); auto r = w.get(SC_WINDOW_LOCAL_STORAGE); w.release(); return r.value(); }
inline ref session_storage() { auto w = window(); auto r = w.get(SC_WINDOW_SESSION_STORAGE); w.release(); return r.value(); }
}
