#pragma once
#if TGE_SHOWCASE_ABI != 3
#error "GVIP cannot be combined with another ABI"
#endif
#include "tge-wasm-gc.h" // IWYU pragma: export
#include "detail/reference.h" // IWYU pragma: export
