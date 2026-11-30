/**
 * The Great Escape -- C/C++ header for tge-wasm-gc.
 *
 * tge-wasm-gc is Wasm-GC-native. The portable C/C++ surface exposes ABI
 * constants and the required GC type/vtable layout; actual object storage and
 * call_ref dispatch require WAT, IR, or another GC-aware frontend.
 */

#pragma once

#include "generated/tge-wasm-gc.bindings.h"
#include "detail/base.utilities.h"
