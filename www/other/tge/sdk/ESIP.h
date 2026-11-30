#pragma once
#if TGE_SHOWCASE_ABI != 2
#error "ESIP cannot be combined with another ABI"
#endif
#include "tge-externref.h" // IWYU pragma: export
#include "detail/reference.h" // IWYU pragma: export
