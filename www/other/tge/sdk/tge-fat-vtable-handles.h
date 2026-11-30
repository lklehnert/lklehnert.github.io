/**
 * The Great Escape -- C/C++ SDK header for tge-fat-vtable-handles.
 */

#pragma once

#include "generated/tge-fat-vtable-handles.bindings.h"
#include "detail/base.utilities.h"

#ifdef __cplusplus
namespace tge {

inline WebBrowserWindow* window()
{
    static WebBrowserWindow window_object {};
    if (window_object.handle)
        return &window_object;

    WebBrowserObject object {};
    auto status = ::singleton(WEB_BROWSER_SINGLETON_WINDOW, &object);
    if (status != 0 || !object.handle)
        return nullptr;

    window_object.vtbl = reinterpret_cast<WebBrowserWindowVTable const*>(object.vtbl);
    window_object.handle = object.handle;
    return &window_object;
}

inline wrapper<WebBrowserDocument> document()
{
    auto* window_object = window();
    if (!window_object)
        return {};

    wrapper<WebBrowserDocument> document;
    if (call(window_object, &WebBrowserWindowVTable::document, &document) != 0)
        return {};
    return document;
}

inline wrapper<WebBrowserConsole> console()
{
    auto* window_object = window();
    if (!window_object)
        return {};

    wrapper<WebBrowserConsole> console;
    if (call(window_object, &WebBrowserWindowVTable::console, &console) != 0)
        return {};
    return console;
}

inline wrapper<WebBrowserStorage> local_storage()
{
    auto* window_object = window();
    if (!window_object)
        return {};

    wrapper<WebBrowserStorage> storage;
    if (call(window_object, &WebBrowserWindowVTable::local_storage, &storage) != 0)
        return {};
    return storage;
}

inline wrapper<WebBrowserStorage> session_storage()
{
    auto* window_object = window();
    if (!window_object)
        return {};

    wrapper<WebBrowserStorage> storage;
    if (call(window_object, &WebBrowserWindowVTable::session_storage, &storage) != 0)
        return {};
    return storage;
}

inline wrapper<WebBrowserIDBFactory> indexed_db()
{
    auto* window_object = window();
    if (!window_object)
        return {};

    wrapper<WebBrowserIDBFactory> indexed_db;
    if (call(window_object, &WebBrowserWindowVTable::indexed_db, &indexed_db) != 0)
        return {};
    return indexed_db;
}

} // namespace tge
#endif
