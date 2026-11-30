#pragma once
#define SC_CONSOLE_LOG 618u
#define SC_DOCUMENT_GET_ELEMENT_BY_ID 822u
#define SC_DOCUMENT_CREATE_ELEMENT 839u
#define SC_DOCUMENT_CREATE_TEXT_NODE 842u
#define SC_DOCUMENT_BODY 857u
#define SC_DOCUMENT_QUERY_SELECTOR 906u
#define SC_ELEMENT_SET_CLASS_NAME 1140u
#define SC_ELEMENT_SET_ATTRIBUTE 1149u
#define SC_ELEMENT_SET_INNER_HTML 1198u
#define SC_ELEMENT_REMOVE 1225u
#define SC_NODE_TEXT_CONTENT 3617u
#define SC_NODE_SET_TEXT_CONTENT 3618u
#define SC_NODE_APPEND_CHILD 3629u
#define SC_STORAGE_GET_ITEM 4923u
#define SC_STORAGE_SET_ITEM 4924u
#define SC_STORAGE_REMOVE_ITEM 4925u
#define SC_STRING_BYTE_LENGTH 4936u
#define SC_STRING_BYTE_AT 4937u
#define SC_WINDOW_DOCUMENT 5652u
#define SC_WINDOW_CONSOLE 5724u
#define SC_WINDOW_LOCAL_STORAGE 5959u
#define SC_WINDOW_SESSION_STORAGE 5960u
inline char const* showcase_method_name(unsigned selector) {
switch (selector) {
case 618: return "Console__log";
case 822: return "Document__get_element_by_id";
case 839: return "Document__create_element";
case 842: return "Document__create_text_node";
case 857: return "Document__body";
case 906: return "Document__query_selector";
case 1140: return "Element__set_class_name";
case 1149: return "Element__set_attribute";
case 1198: return "Element__set_inner_html";
case 1225: return "Element__remove";
case 3617: return "Node__text_content";
case 3618: return "Node__set_text_content";
case 3629: return "Node__append_child";
case 4923: return "Storage__get_item";
case 4924: return "Storage__set_item";
case 4925: return "Storage__remove_item";
case 4936: return "String__byte_length";
case 4937: return "String__byte_at";
case 5652: return "Window__document";
case 5724: return "Window__console";
case 5959: return "Window__local_storage";
case 5960: return "Window__session_storage";
default: return nullptr;
}
}
