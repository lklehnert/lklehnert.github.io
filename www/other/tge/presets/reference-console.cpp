#include "ESIP.h"

extern "C" void _start() {
    auto console = tge::console();
    console->log("Hello, World! From the reference-native ABI.");
    console.release();
}
