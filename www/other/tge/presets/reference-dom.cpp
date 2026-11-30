#include "ESIP.h"

// Change the include to GVIP.h or EDIA.h and press Play.
extern "C" void _start() {
    auto document = tge::document();
    auto body = document->body().value();
    auto heading = document->create_element("h1").value();
    heading->set_text_content("Hello from C++ and WebAssembly!");
    body->append_child(&heading);

    auto text = document->create_element("p").value();
    text->set_text_content("This page was created through the browser host ABI.");
    body->append_child(&text);

    heading.release();
    text.release();
    body.release();
    document.release();
}
