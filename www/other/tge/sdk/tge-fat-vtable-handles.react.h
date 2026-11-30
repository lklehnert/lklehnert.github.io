#pragma once

#ifndef __cplusplus
#error "tge-fat-vtable-handles.react.h is C++ only"
#endif

#include "tge-fat-vtable-handles.h"

#ifndef TGE_REACT_PLACEMENT_NEW_DEFINED
#define TGE_REACT_PLACEMENT_NEW_DEFINED
inline void* operator new(usize, void* storage) noexcept { return storage; }
inline void operator delete(void*, void*) noexcept { }
#endif

namespace tge::react {

namespace detail {

static constexpr u32 max_components = 128;
static constexpr u32 max_hooks = 64;
static constexpr u32 max_event_handlers = 128;
static constexpr u32 max_event_dispatchers = 128;
static constexpr u32 max_props = 12;
static constexpr u32 max_children = 128;
static constexpr usize object_memory_size = 16u * 1024u * 1024u;
static constexpr usize object_memory_align = 16;
static constexpr u32 hook_storage_size = 64;
static constexpr u32 hook_storage_align = 16;
static constexpr u32 render_storage_size = 128;
static constexpr u32 render_storage_align = 16;
static constexpr u32 event_handler_storage_size = 96;
static constexpr u32 event_handler_storage_align = 16;

struct component_frame;

inline u32 hash_bytes(u32 hash, void const* data, usize size)
{
    auto const* bytes = static_cast<u8 const*>(data);
    for (usize index = 0; index < size; ++index) {
        hash ^= bytes[index];
        hash *= 16777619u;
    }
    return hash;
}

template<typename T>
inline u32 hash_value(u32 hash, T const& value)
{
    return hash_bytes(hash, &value, sizeof(T));
}

} // namespace detail

struct dependencies {
    u32 hash { 2166136261u };
    u32 count { 0 };
    bool always_changed { false };
};

inline dependencies deps()
{
    return {};
}

template<typename First, typename... Rest>
inline dependencies deps(First const& first, Rest const&... rest)
{
    dependencies result;
    result.count = 1 + sizeof...(Rest);
    result.hash = detail::hash_value(result.hash, first);
    ((result.hash = detail::hash_value(result.hash, rest)), ...);
    return result;
}

namespace detail {

struct hook_slot {
    bool active { false };
    bool deps_valid { false };
    u32 deps_hash { 0 };
    u32 deps_count { 0 };
    void (*destroy)(void*) { nullptr };
    alignas(hook_storage_align) u8 storage[hook_storage_size] {};
};

enum class prop_kind : u8 {
    Attribute,
    EventListener,
};

struct prop {
    prop_kind kind { prop_kind::Attribute };
    char const* name { nullptr };
    char const* value { nullptr };
    WebBrowserEventListenerCallback listener { nullptr };
};

enum class node_kind : u8 {
    Element,
    Text,
};

struct vnode {
    node_kind kind { node_kind::Element };
    component_frame* owner_frame { nullptr };
    char const* tag { nullptr };
    char const* text { nullptr };
    char owned_text[64] {};
    prop props[max_props] {};
    u32 prop_count { 0 };
    vnode* children[max_children] {};
    u32 child_count { 0 };
};

struct event_handler {
    bool active { false };
    u32 dispatcher_id { 0 };
    WebBrowserEventListenerCallback listener { nullptr };
    void (*invoke)(void*, WebBrowserEvent*) { nullptr };
    void (*destroy)(void*) { nullptr };
    alignas(event_handler_storage_align) u8 storage[event_handler_storage_size] {};
};

struct component_frame {
    component_frame() {}
    bool active { false };
    bool rendering { false };
    bool rerender_requested { false };
    u32 id { 0 };
    u32 parent_id { 0 };
    u32 parent_slot { 0 };
    uptr type_key { 0 };
    WebBrowserNode container {};
    WebBrowserNode mounted_node {};
    hook_slot hooks[max_hooks] {};
    u32 hook_index { 0 };
    u32 child_component_index { 0 };
    event_handler event_handlers[max_event_handlers] {};
    u32 event_handler_count { 0 };
    vnode* (*render_invoke)(void*) { nullptr };
    void (*render_destroy)(void*) { nullptr };
    alignas(render_storage_align) u8 render_storage[render_storage_size] {};
};

struct event_dispatch_entry {
    bool active { false };
    component_frame* frame { nullptr };
    u32 handler_id { 0 };
};

} // namespace detail

using vnode = detail::vnode;
using prop = detail::prop;
using component_function = vnode* (*)();

namespace detail {

struct runtime_state {
    runtime_state() {
        auto pages = __builtin_wasm_memory_grow(0, object_memory_size / 65536u);
        object_memory = pages == static_cast<usize>(-1) ? nullptr : reinterpret_cast<u8*>(pages * 65536u);
    }
    u8* object_memory { nullptr };
    usize object_memory_offset { 0 };
    bool mounted { false };
    bool rendering_root { false };
    component_function component { nullptr };
    WebBrowserNode container {};
    WebBrowserNode mounted_node {};
    component_frame frames[max_components] {};
    event_dispatch_entry event_dispatchers[max_event_dispatchers] {};
    u32 frame_count { 0 };
    component_frame* current_frame { nullptr };
    u32 event_dispatch_depth { 0 };
    component_frame* pending_frame { nullptr };
    bool pending_root_render { false };
    i32 last_error { 0 };
};

inline runtime_state& runtime()
{
    static runtime_state state {};
    return state;
}

inline usize align_up(usize value, usize alignment)
{
    auto mask = alignment - 1;
    return (value + mask) & ~mask;
}

inline void* allocate_object_memory(usize size, usize alignment)
{
    auto& state = runtime();
    if (!state.object_memory) { state.last_error = -101; return nullptr; }
    auto offset = align_up(state.object_memory_offset, alignment);
    if (offset > object_memory_size || size > object_memory_size - offset) {
        state.last_error = -101;
        return nullptr;
    }
    state.object_memory_offset = offset + size;
    return state.object_memory + offset;
}

template<typename T>
inline void destroy_value(void* storage)
{
    reinterpret_cast<T*>(storage)->~T();
}

inline void release_raw_node(WebBrowserNode& node)
{
    if (node.handle)
        (void)::release(node.handle);
    node = {};
}

inline component_frame* root_frame()
{
    auto& state = runtime();
    if (state.frame_count == 0) {
        auto& frame = state.frames[0];
        frame = {};
        frame.active = true;
        frame.id = 1;
        state.frame_count = 1;
    }
    return &state.frames[0];
}

inline void reset_frame_event_handlers(component_frame& frame)
{
    auto& state = runtime();
    for (u32 index = 0; index < frame.event_handler_count; ++index) {
        auto& handler = frame.event_handlers[index];
        if (handler.dispatcher_id > 0 && handler.dispatcher_id <= max_event_dispatchers)
            state.event_dispatchers[handler.dispatcher_id - 1] = {};
        if (handler.active && handler.destroy)
            handler.destroy(handler.storage);
        handler = {};
    }
    frame.event_handler_count = 0;
}

template<typename Renderer>
inline vnode* invoke_renderer(void* storage)
{
    return (*reinterpret_cast<Renderer*>(storage))();
}

template<typename Renderer>
inline void destroy_renderer(void* storage)
{
    reinterpret_cast<Renderer*>(storage)->~Renderer();
}

template<typename Renderer>
inline void store_renderer(component_frame& frame, Renderer renderer)
{
    static_assert(sizeof(Renderer) <= render_storage_size, "REACT_COMPONENT captured arguments exceed render storage");
    static_assert(alignof(Renderer) <= render_storage_align, "REACT_COMPONENT captured arguments exceed render alignment");

    if (frame.render_destroy)
        frame.render_destroy(frame.render_storage);
    new (frame.render_storage) Renderer(renderer);
    frame.render_invoke = invoke_renderer<Renderer>;
    frame.render_destroy = destroy_renderer<Renderer>;
}

inline component_frame* find_or_create_child_frame(component_frame& parent, uptr type_key, u32 slot)
{
    auto& state = runtime();
    for (u32 index = 0; index < state.frame_count; ++index) {
        auto& frame = state.frames[index];
        if (frame.active && frame.parent_id == parent.id && frame.parent_slot == slot && frame.type_key == type_key)
            return &frame;
    }

    if (state.frame_count >= max_components) {
        state.last_error = -106;
        return nullptr;
    }

    auto& frame = state.frames[state.frame_count++];
    frame = {};
    frame.active = true;
    frame.id = state.frame_count;
    frame.parent_id = parent.id;
    frame.parent_slot = slot;
    frame.type_key = type_key;
    return &frame;
}

inline vnode* render_frame(component_frame& frame)
{
    auto& state = runtime();
    if (!frame.render_invoke) {
        state.last_error = -107;
        return nullptr;
    }

    auto* previous_frame = state.current_frame;
    state.current_frame = &frame;
    frame.rendering = true;
    frame.rerender_requested = false;
    frame.hook_index = 0;
    frame.child_component_index = 0;
    reset_frame_event_handlers(frame);

    auto* root = frame.render_invoke(frame.render_storage);
    frame.rendering = false;
    state.current_frame = previous_frame;

    if (root && !root->owner_frame)
        root->owner_frame = &frame;
    return root;
}

template<typename Renderer>
inline vnode* component_boundary(uptr type_key, Renderer renderer)
{
    auto& state = runtime();
    auto* parent = state.current_frame ? state.current_frame : root_frame();
    auto slot = parent->child_component_index++;
    auto* frame = find_or_create_child_frame(*parent, type_key, slot);
    if (!frame)
        return nullptr;
    store_renderer(*frame, renderer);
    return render_frame(*frame);
}

template<typename Function>
inline uptr component_type_key(Function function)
{
    return reinterpret_cast<uptr>(function);
}

inline vnode* allocate_node()
{
    auto* node = static_cast<vnode*>(allocate_object_memory(sizeof(vnode), alignof(vnode)));
    if (!node)
        return nullptr;
    *node = {};
    return node;
}

template<typename Handler>
inline void invoke_event_handler(void* storage, WebBrowserEvent* event)
{
    (*reinterpret_cast<Handler*>(storage))(event);
}

template<typename Handler>
inline void destroy_event_handler(void* storage)
{
    reinterpret_cast<Handler*>(storage)->~Handler();
}

inline WebBrowserEventListenerCallback event_dispatcher_for_id(u32 id);

inline u32 allocate_event_dispatcher(component_frame& frame, u32 handler_id)
{
    auto& state = runtime();
    for (u32 index = 0; index < max_event_dispatchers; ++index) {
        auto& entry = state.event_dispatchers[index];
        if (entry.active)
            continue;
        entry.active = true;
        entry.frame = &frame;
        entry.handler_id = handler_id;
        return index + 1;
    }

    state.last_error = -110;
    return 0;
}

template<typename Handler>
inline u32 store_event_handler(component_frame& frame, Handler handler)
{
    static_assert(sizeof(Handler) <= event_handler_storage_size, "event handler capture exceeds tge::react storage");
    static_assert(alignof(Handler) <= event_handler_storage_align, "event handler capture exceeds tge::react alignment");

    if (frame.event_handler_count >= max_event_handlers) {
        runtime().last_error = -105;
        return 0;
    }

    auto id = ++frame.event_handler_count;
    auto dispatcher_id = allocate_event_dispatcher(frame, id);
    if (dispatcher_id == 0)
        return 0;

    auto& slot = frame.event_handlers[id - 1];
    new (slot.storage) Handler(handler);
    slot.active = true;
    slot.dispatcher_id = dispatcher_id;
    slot.listener = event_dispatcher_for_id(dispatcher_id);
    slot.invoke = invoke_event_handler<Handler>;
    slot.destroy = destroy_event_handler<Handler>;
    return id;
}

inline i32 render_current();
inline i32 rerender_frame(component_frame& frame);
inline void process_pending_render();

inline void invoke_stored_event_handler(event_handler& handler, WebBrowserEvent* raw_event)
{
    if (!handler.invoke)
        return;

    auto& state = runtime();
    ++state.event_dispatch_depth;
    handler.invoke(handler.storage, raw_event);
    --state.event_dispatch_depth;

    if (state.event_dispatch_depth == 0)
        process_pending_render();
}

inline void dispatch_global_event(u32 dispatcher_id, WebBrowserEvent* raw_event)
{
    auto& state = runtime();
    if (dispatcher_id == 0 || dispatcher_id > max_event_dispatchers)
        return;

    auto& entry = state.event_dispatchers[dispatcher_id - 1];
    if (!entry.active || !entry.frame || entry.handler_id == 0 || entry.handler_id > entry.frame->event_handler_count)
        return;

    auto& handler = entry.frame->event_handlers[entry.handler_id - 1];
    invoke_stored_event_handler(handler, raw_event);
}

#define TGE_REACT_EVENT_DISPATCHER_IDS(X) \
    X(1) X(2) X(3) X(4) X(5) X(6) X(7) X(8) \
    X(9) X(10) X(11) X(12) X(13) X(14) X(15) X(16) \
    X(17) X(18) X(19) X(20) X(21) X(22) X(23) X(24) \
    X(25) X(26) X(27) X(28) X(29) X(30) X(31) X(32) \
    X(33) X(34) X(35) X(36) X(37) X(38) X(39) X(40) \
    X(41) X(42) X(43) X(44) X(45) X(46) X(47) X(48) \
    X(49) X(50) X(51) X(52) X(53) X(54) X(55) X(56) \
    X(57) X(58) X(59) X(60) X(61) X(62) X(63) X(64) \
    X(65) X(66) X(67) X(68) X(69) X(70) X(71) X(72) \
    X(73) X(74) X(75) X(76) X(77) X(78) X(79) X(80) \
    X(81) X(82) X(83) X(84) X(85) X(86) X(87) X(88) \
    X(89) X(90) X(91) X(92) X(93) X(94) X(95) X(96) \
    X(97) X(98) X(99) X(100) X(101) X(102) X(103) X(104) \
    X(105) X(106) X(107) X(108) X(109) X(110) X(111) X(112) \
    X(113) X(114) X(115) X(116) X(117) X(118) X(119) X(120) \
    X(121) X(122) X(123) X(124) X(125) X(126) X(127) X(128)

#define TGE_REACT_DEFINE_EVENT_DISPATCHER(id) \
    inline void event_dispatcher_##id(WebBrowserEvent* event) { dispatch_global_event(id, event); }
TGE_REACT_EVENT_DISPATCHER_IDS(TGE_REACT_DEFINE_EVENT_DISPATCHER)
#undef TGE_REACT_DEFINE_EVENT_DISPATCHER

inline WebBrowserEventListenerCallback event_dispatcher_for_id(u32 id)
{
    switch (id) {
#define TGE_REACT_EVENT_DISPATCHER_CASE(item_id) \
    case item_id: \
        return event_dispatcher_##item_id;
        TGE_REACT_EVENT_DISPATCHER_IDS(TGE_REACT_EVENT_DISPATCHER_CASE)
#undef TGE_REACT_EVENT_DISPATCHER_CASE
    default:
        return nullptr;
    }
}

#undef TGE_REACT_EVENT_DISPATCHER_IDS

inline bool deps_changed(hook_slot& slot, dependencies dependency_list)
{
    if (dependency_list.always_changed)
        return true;
    if (!slot.deps_valid)
        return true;
    return slot.deps_hash != dependency_list.hash || slot.deps_count != dependency_list.count;
}

inline void store_deps(hook_slot& slot, dependencies dependency_list)
{
    slot.deps_valid = true;
    slot.deps_hash = dependency_list.hash;
    slot.deps_count = dependency_list.count;
}

inline dependencies always_changed_deps()
{
    dependencies dependency_list;
    dependency_list.always_changed = true;
    return dependency_list;
}

inline u32 next_hook_index()
{
    auto& state = runtime();
    auto* frame = state.current_frame;
    if (!frame || frame->hook_index >= max_hooks) {
        state.last_error = -100;
        return 0;
    }
    return frame->hook_index++;
}

inline i32 append_child(WebBrowserNode const& parent, WebBrowserNode const& child, WebBrowserNode* out_child)
{
    return tge::call(parent, &WebBrowserNodeVTable::append_child, child.handle, out_child);
}

inline bool vnode_contains_component(vnode const* node)
{
    if (!node)
        return false;
    if (node->owner_frame)
        return true;
    for (u32 index = 0; index < node->child_count; ++index) {
        if (vnode_contains_component(node->children[index]))
            return true;
    }
    return false;
}

inline i32 remove_frame_node(component_frame& frame)
{
    if (!frame.mounted_node.handle)
        return 0;

    auto mounted_element = tge::util::cast<WebBrowserElement>(frame.mounted_node);
    auto remove_status = tge::call(mounted_element, &WebBrowserElementVTable::remove);
    if (remove_status == 0) {
        release_raw_node(frame.mounted_node);
        return 0;
    }

    WebBrowserNode removed {};
    auto status = tge::call(frame.container, &WebBrowserNodeVTable::remove_child, frame.mounted_node.handle, &removed);
    release_raw_node(removed);
    release_raw_node(frame.mounted_node);
    return status;
}

inline i32 remove_mounted_node(runtime_state& state)
{
    if (!state.mounted_node.handle)
        return 0;
    auto mounted_element = tge::util::cast<WebBrowserElement>(state.mounted_node);
    auto remove_status = tge::call(mounted_element, &WebBrowserElementVTable::remove);
    if (remove_status == 0) {
        release_raw_node(state.mounted_node);
        return 0;
    }
    WebBrowserNode removed {};
    auto status = tge::call(state.container, &WebBrowserNodeVTable::remove_child, state.mounted_node.handle, &removed);
    release_raw_node(removed);
    release_raw_node(state.mounted_node);
    return status;
}

inline i32 build_dom(WebBrowserNode const& parent, vnode const* node, WebBrowserNode* out_node)
{
    if (!node || !out_node)
        return -2;

    auto document = tge::document();
    if (!document.is_valid())
        return -2;

    if (node->kind == node_kind::Text) {
        wrapper<WebBrowserElement> text_element;
        auto status = document->create_element("span", &text_element);
        if (status != 0)
            return status;
        status = text_element->set_text_content(node->text ? node->text : "");
        if (status != 0)
            return status;

        auto raw_text_node = tge::util::cast<WebBrowserNode>(text_element.$);
        status = append_child(parent, raw_text_node, out_node);
        return status;
    }

    wrapper<WebBrowserElement> element;
    auto status = document->create_element(node->tag ? node->tag : "div", &element);
    if (status != 0)
        return status;

    for (u32 index = 0; index < node->prop_count; ++index) {
        auto const& item = node->props[index];
        if (!item.name)
            continue;
        if (item.kind == prop_kind::Attribute) {
            status = element->set_attribute(item.name, item.value ? item.value : "");
        } else {
            status = element->add_event_listener(item.name, item.listener);
        }
        if (status != 0)
            return status;
    }

    auto raw_element_node = tge::util::cast<WebBrowserNode>(element.$);
    status = append_child(parent, raw_element_node, out_node);
    if (status != 0)
        return status;
    if (node->owner_frame) {
        node->owner_frame->container = parent;
        node->owner_frame->mounted_node = *out_node;
    }

    for (u32 index = 0; index < node->child_count; ++index) {
        auto* child_vnode = node->children[index];
        WebBrowserNode child {};
        status = build_dom(*out_node, child_vnode, &child);
        if (!child_vnode || (!child_vnode->owner_frame && !vnode_contains_component(child_vnode)))
            release_raw_node(child);
        if (status != 0)
            return status;
    }

    return 0;
}

inline i32 rerender_frame(component_frame& frame)
{
    auto& state = runtime();
    if (!frame.mounted_node.handle)
        return -2;

    state.object_memory_offset = 0;
    state.last_error = 0;
    auto* root = render_frame(frame);
    auto render_error = state.last_error;
    if (render_error != 0)
        return render_error;
    if (!root)
        return -2;

    auto status = remove_frame_node(frame);
    if (status != 0) {
        state.last_error = status;
        return status;
    }

    WebBrowserNode mounted_node {};
    status = build_dom(frame.container, root, &mounted_node);
    if (status != 0) {
        release_raw_node(mounted_node);
        state.last_error = status;
        return status;
    }
    if (!root->owner_frame)
        frame.mounted_node = mounted_node;

    if (frame.rerender_requested)
        return rerender_frame(frame);
    return 0;
}

inline i32 render_current();

inline void schedule_render(component_frame* frame)
{
    auto& state = runtime();
    if (!state.mounted || !frame)
        return;
    if (state.event_dispatch_depth > 0) {
        frame->rerender_requested = true;
        if (!state.pending_frame)
            state.pending_frame = frame;
        else if (state.pending_frame != frame)
            state.pending_root_render = true;
        return;
    }
    if (frame->rendering || state.rendering_root) {
        frame->rerender_requested = true;
        return;
    }
    if (frame->container.handle && frame->mounted_node.handle)
        (void)rerender_frame(*frame);
    else
        (void)render_current();
}

inline void process_pending_render()
{
    auto& state = runtime();
    auto* frame = state.pending_frame;
    auto render_root = state.pending_root_render;
    state.pending_frame = nullptr;
    state.pending_root_render = false;

    if (render_root) {
        (void)render_current();
        return;
    }
    if (!frame)
        return;
    frame->rerender_requested = false;
    if (frame->container.handle && frame->mounted_node.handle)
        (void)rerender_frame(*frame);
    else
        (void)render_current();
}

inline i32 render_current()
{
    auto& state = runtime();
    if (!state.mounted || !state.component || !state.container.handle)
        return -2;

    state.rendering_root = true;
    state.object_memory_offset = 0;
    state.last_error = 0;
    auto* root = root_frame();
    root->child_component_index = 0;
    auto* previous_frame = state.current_frame;
    state.current_frame = root;
    auto* root_node = state.component();
    state.current_frame = previous_frame;
    state.rendering_root = false;

    auto render_error = state.last_error;
    if (render_error != 0)
        return render_error;
    if (!root_node)
        return -2;

    auto status = remove_mounted_node(state);
    if (status != 0)
        return status;

    WebBrowserNode mounted_node {};
    status = build_dom(state.container, root_node, &mounted_node);
    if (status != 0) {
        release_raw_node(mounted_node);
        return status;
    }
    state.mounted_node = mounted_node;
    return 0;
}

inline void append_part(vnode* node, prop const& item)
{
    if (!node)
        return;
    if (node->prop_count >= max_props) {
        runtime().last_error = -102;
        return;
    }
    node->props[node->prop_count++] = item;
}

inline void append_part(vnode* node, vnode* child)
{
    if (!node || !child)
        return;
    if (node->child_count >= max_children) {
        runtime().last_error = -103;
        return;
    }
    node->children[node->child_count++] = child;
}

inline void append_part(vnode* node, char const* text_value);

template<typename Handler>
inline prop event_handler_prop(char const* name, Handler handler)
{
    auto& state = runtime();
    auto* frame = state.current_frame;
    prop item;
    item.kind = prop_kind::EventListener;
    item.name = name;
    if (!frame) {
        state.last_error = -108;
        return item;
    }

    auto handler_id = store_event_handler(*frame, handler);
    if (handler_id > 0)
        item.listener = frame->event_handlers[handler_id - 1].listener;
    return item;
}

} // namespace detail

template<typename T>
class state {
public:
    state() = default;

    T& get() const
    {
        auto& slot = m_frame->hooks[m_index];
        return *reinterpret_cast<T*>(slot.storage);
    }

    void set(T const& new_value) const
    {
        get() = new_value;
        detail::schedule_render(m_frame);
    }

    operator T const&() const
    {
        return get();
    }

private:
    template<typename U>
    friend state<U> use_state(U const&);

    state(detail::component_frame* frame, u32 index)
        : m_frame(frame)
        , m_index(index)
    {
    }

    detail::component_frame* m_frame { nullptr };
    u32 m_index { 0 };
};

template<typename T>
inline state<T> use_state(T const& initial_value)
{
    static_assert(sizeof(T) <= detail::hook_storage_size, "use_state value too large for tge::react hook storage");
    static_assert(alignof(T) <= detail::hook_storage_align, "use_state value alignment too large for tge::react hook storage");

    auto& runtime = detail::runtime();
    auto* frame = runtime.current_frame;
    auto index = detail::next_hook_index();
    auto& slot = frame->hooks[index];
    if (!slot.active) {
        new (slot.storage) T(initial_value);
        slot.destroy = detail::destroy_value<T>;
        slot.active = true;
    }
    return state<T>(frame, index);
}

template<typename Effect>
inline void use_effect(Effect effect, dependencies dependency_list)
{
    auto& runtime = detail::runtime();
    auto* frame = runtime.current_frame;
    auto index = detail::next_hook_index();
    auto& slot = frame->hooks[index];
    if (!slot.active) {
        slot.active = true;
        slot.destroy = nullptr;
    }
    if (!detail::deps_changed(slot, dependency_list))
        return;
    detail::store_deps(slot, dependency_list);
    effect();
}

template<typename Effect>
inline void use_effect(Effect effect)
{
    use_effect(effect, detail::always_changed_deps());
}

template<typename T, typename Factory>
inline T& use_memo(Factory factory, dependencies dependency_list)
{
    static_assert(sizeof(T) <= detail::hook_storage_size, "use_memo value too large for tge::react hook storage");
    static_assert(alignof(T) <= detail::hook_storage_align, "use_memo value alignment too large for tge::react hook storage");

    auto& runtime = detail::runtime();
    auto* frame = runtime.current_frame;
    auto index = detail::next_hook_index();
    auto& slot = frame->hooks[index];
    if (!slot.active) {
        new (slot.storage) T(factory());
        slot.destroy = detail::destroy_value<T>;
        slot.active = true;
        detail::store_deps(slot, dependency_list);
    } else if (detail::deps_changed(slot, dependency_list)) {
        if (slot.destroy)
            slot.destroy(slot.storage);
        new (slot.storage) T(factory());
        detail::store_deps(slot, dependency_list);
    }
    return *reinterpret_cast<T*>(slot.storage);
}

template<typename T, typename Factory>
inline T& use_memo(Factory factory)
{
    return use_memo<T>(factory, detail::always_changed_deps());
}

inline prop attr(char const* name, char const* value)
{
    prop item;
    item.kind = detail::prop_kind::Attribute;
    item.name = name;
    item.value = value;
    return item;
}

inline prop id(char const* value) { return attr("id", value); }
inline prop class_name(char const* value) { return attr("class", value); }
inline prop style(char const* value) { return attr("style", value); }

inline prop on(char const* event_name, WebBrowserEventListenerCallback listener)
{
    prop item;
    item.kind = detail::prop_kind::EventListener;
    item.name = event_name;
    item.listener = listener;
    return item;
}

inline prop on_click(WebBrowserEventListenerCallback listener)
{
    return on("click", listener);
}

template<typename Handler>
inline prop on_click(Handler handler)
{
    return detail::event_handler_prop("click", handler);
}

template<typename Handler>
inline prop on_submit(Handler handler)
{
    return detail::event_handler_prop("submit", handler);
}

inline vnode* text(char const* value)
{
    auto* node = detail::allocate_node();
    if (!node)
        return nullptr;
    node->kind = detail::node_kind::Text;
    node->text = value ? value : "";
    return node;
}

inline vnode* text(i32 value)
{
    auto* node = detail::allocate_node();
    if (!node)
        return nullptr;
    node->kind = detail::node_kind::Text;
    tge::util::snprintf(node->owned_text, sizeof(node->owned_text), "%d", value);
    node->text = node->owned_text;
    return node;
}

namespace detail {

inline void append_part(vnode* node, char const* text_value)
{
    append_part(node, react::text(text_value));
}

} // namespace detail

template<typename... Parts>
inline vnode* el(char const* tag, Parts const&... parts)
{
    auto* node = detail::allocate_node();
    if (!node)
        return nullptr;
    node->kind = detail::node_kind::Element;
    node->tag = tag;
    (detail::append_part(node, parts), ...);
    return node;
}

inline vnode* append(vnode* node, prop const& item)
{
    detail::append_part(node, item);
    return node;
}

inline vnode* append(vnode* node, vnode* child)
{
    detail::append_part(node, child);
    return node;
}

inline vnode* append(vnode* node, char const* text_value)
{
    detail::append_part(node, text_value);
    return node;
}

template<typename... Parts> inline vnode* div(Parts const&... parts) { return el("div", parts...); }
template<typename... Parts> inline vnode* span(Parts const&... parts) { return el("span", parts...); }
template<typename... Parts> inline vnode* p(Parts const&... parts) { return el("p", parts...); }
template<typename... Parts> inline vnode* h1(Parts const&... parts) { return el("h1", parts...); }
template<typename... Parts> inline vnode* button(Parts const&... parts) { return el("button", parts...); }
template<typename... Parts> inline vnode* input(Parts const&... parts) { return el("input", parts...); }
template<typename... Parts> inline vnode* form(Parts const&... parts) { return el("form", parts...); }
template<typename... Parts> inline vnode* ul(Parts const&... parts) { return el("ul", parts...); }
template<typename... Parts> inline vnode* li(Parts const&... parts) { return el("li", parts...); }

inline i32 rerender()
{
    return detail::render_current();
}

inline void unmount()
{
    auto& state = detail::runtime();
    if (state.mounted)
        (void)detail::remove_mounted_node(state);
    detail::release_raw_node(state.container);
    state.component = nullptr;
    state.mounted = false;
    state.rendering_root = false;
    for (u32 index = 0; index < state.frame_count; ++index) {
        auto& frame = state.frames[index];
        detail::reset_frame_event_handlers(frame);
        if (frame.render_destroy)
            frame.render_destroy(frame.render_storage);
        for (u32 hook_index = 0; hook_index < detail::max_hooks; ++hook_index) {
            auto& slot = frame.hooks[hook_index];
            if (slot.active && slot.destroy)
                slot.destroy(slot.storage);
        }
        frame = {};
    }
    state.frame_count = 0;
    state.current_frame = nullptr;
}

inline i32 mount(WebBrowserNode container, component_function component)
{
    unmount();
    auto& state = detail::runtime();
    state.container = container;
    state.component = component;
    state.mounted = true;
    (void)detail::root_frame();
    return rerender();
}

template<typename Raw>
inline i32 mount(wrapper<Raw>&& container, component_function component)
{
    return mount(tge::util::cast<WebBrowserNode>(container.take()), component);
}

inline i32 mount_to_body(component_function component)
{
    auto document = tge::document();
    if (!document.is_valid())
        return -2;

    wrapper<WebBrowserHTMLElement> body;
    auto status = document->body(&body);
    if (status != 0)
        return status;
    if (!body.is_valid())
        return -2;

    return mount(tge::util::move(body), component);
}

} // namespace tge::react

#define REACT_COMPONENT(name, ...)                                                                                 \
    static tge::react::vnode* name##_react_impl(__VA_ARGS__);                                                      \
    template<typename... TGEReactArgs>                                                                             \
    static tge::react::vnode* name(TGEReactArgs const&... tge_react_args)                                          \
    {                                                                                                              \
        return tge::react::detail::component_boundary(                                                             \
            tge::react::detail::component_type_key(&name##_react_impl),                                            \
            [=]() -> tge::react::vnode* { return name##_react_impl(tge_react_args...); });                         \
    }                                                                                                              \
    static tge::react::vnode* name##_react_impl(__VA_ARGS__)
