/**
 * The Great Escape -- C/C++ header for tge-externref.
 *
 * tge-externref is reference-native and does not expose the fat-pointer C++
 * object model. Current C/C++ wasm32 toolchains still need an application-level
 * indirection, such as a tiny WAT/assembly shim, to persist externref state.
 */

#pragma once

#include "generated/tge-externref.bindings.h"
#include "detail/base.utilities.h"
