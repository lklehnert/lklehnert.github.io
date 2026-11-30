#include "HVIP.h"

/* This is horribly unsafe but good enough for a simple demonstration */
extern "C" void _start() {
    auto h1 = tge::document()->create_element("h1").value();
    h1->set_text_content("Hello, World!");
    tge::document()->body().value()->append_child(&h1);
}
