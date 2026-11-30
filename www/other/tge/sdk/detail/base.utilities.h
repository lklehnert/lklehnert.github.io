/**
 * The Great Escape -- shared C/C++ SDK utilities.
 *
 * Include through sdk/tge-fat-vtable-handles.h, sdk/tge-externref.h, or another ABI-specific SDK header.
 */

#pragma once

#include <stdarg.h>

#ifdef __cplusplus
namespace tge {
namespace util {
#endif

static inline usize strlen(char const* str)
{
    usize length = 0;
    while (str && str[length] != '\0')
        ++length;
    return length;
}

static inline char* strcpy(char* destination, char const* source)
{
    char* result = destination;
    if (!destination)
        return destination;

    if (!source) {
        destination[0] = '\0';
        return result;
    }

    while ((*destination++ = *source++) != '\0') { }
    return result;
}

static inline void* memcpy(void* destination, void const* source, usize size)
{
    if (!destination || !source)
        return destination;

    u8* out = (u8*)destination;
    u8 const* in = (u8 const*)source;
    for (usize i = 0; i < size; ++i)
        out[i] = in[i];
    return destination;
}

static inline i32 is_space(char ch)
{
    return ch == ' ' || ch == '\t' || ch == '\n' || ch == '\r' || ch == '\v' || ch == '\f';
}

static inline i32 digit_value(char ch)
{
    if (ch >= '0' && ch <= '9')
        return ch - '0';
    if (ch >= 'a' && ch <= 'z')
        return ch - 'a' + 10;
    if (ch >= 'A' && ch <= 'Z')
        return ch - 'A' + 10;
    return -1;
}

static inline char const* skip_spaces(char const* str)
{
    while (str && is_space(*str))
        ++str;
    return str;
}

static inline u64 parse_unsigned_integer(char const* str, u32 base, u64 max_value, i32* overflow)
{
    if (overflow)
        *overflow = 0;

    str = skip_spaces(str);
    if (!str)
        return 0;

    if (*str == '+')
        ++str;
    else if (*str == '-')
        return 0;

    if (base == 0) {
        base = 10;
        if (str[0] == '0') {
            base = 8;
            if (str[1] == 'x' || str[1] == 'X') {
                base = 16;
                str += 2;
            }
        }
    } else if (base == 16 && str[0] == '0' && (str[1] == 'x' || str[1] == 'X')) {
        str += 2;
    }

    if (base < 2 || base > 36)
        return 0;

    u64 value = 0;
    for (;;) {
        i32 digit = digit_value(*str);
        if (digit < 0 || (u32)digit >= base)
            break;

        u64 unsigned_digit = (u64)digit;
        if (value > (max_value - unsigned_digit) / base) {
            value = max_value;
            if (overflow)
                *overflow = 1;
            while (digit_value(*++str) >= 0) { }
            break;
        }

        value = value * base + unsigned_digit;
        ++str;
    }
    return value;
}

static inline u32 strtou32(char const* str
#ifdef __cplusplus
    , u32 base = 10
#else
    , u32 base
#endif
)
{
    return (u32)parse_unsigned_integer(str, base, UINT32_MAX, 0);
}

static inline u64 strtou64(char const* str
#ifdef __cplusplus
    , u32 base = 10
#else
    , u32 base
#endif
)
{
    return parse_unsigned_integer(str, base, UINT64_MAX, 0);
}

static inline i64 parse_signed_integer(char const* str, u32 base, i64 min_value, i64 max_value)
{
    str = skip_spaces(str);
    if (!str)
        return 0;

    i32 negative = 0;
    if (*str == '-' || *str == '+') {
        negative = *str == '-';
        ++str;
    }

    u64 limit = negative ? ((u64)max_value + 1u) : (u64)max_value;
    u64 value = parse_unsigned_integer(str, base, limit, 0);
    if (!negative)
        return (i64)value;
    if (value == limit)
        return min_value;
    return -(i64)value;
}

static inline i32 strtoi32(char const* str
#ifdef __cplusplus
    , u32 base = 10
#else
    , u32 base
#endif
)
{
    return (i32)parse_signed_integer(str, base, INT32_MIN, INT32_MAX);
}

static inline i64 strtoi64(char const* str
#ifdef __cplusplus
    , u32 base = 10
#else
    , u32 base
#endif
)
{
    return parse_signed_integer(str, base, INT64_MIN, INT64_MAX);
}

struct format_state {
    char* buffer;
    usize capacity;
    usize length;
};

static inline void format_put_char(struct format_state* state, char ch)
{
    if (state->buffer && state->capacity > 0 && state->length + 1 < state->capacity)
        state->buffer[state->length] = ch;
    ++state->length;
}

static inline void format_put_repeat(struct format_state* state, char ch, i32 count)
{
    for (i32 i = 0; i < count; ++i)
        format_put_char(state, ch);
}

static inline void format_put_string(struct format_state* state, char const* text, i32 width, i32 left_align)
{
    if (!text)
        text = "(null)";

    usize text_length = strlen(text);
    i32 padding = width > (i32)text_length ? width - (i32)text_length : 0;
    if (!left_align)
        format_put_repeat(state, ' ', padding);
    for (usize i = 0; i < text_length; ++i)
        format_put_char(state, text[i]);
    if (left_align)
        format_put_repeat(state, ' ', padding);
}

static inline void format_put_unsigned(struct format_state* state, u64 value, u32 base, i32 uppercase, i32 negative, char const* prefix, i32 width, i32 zero_pad, i32 left_align)
{
    char digits[64];
    i32 digit_count = 0;

    if (base < 2 || base > 16)
        base = 10;

    do {
        u32 digit = (u32)(value % base);
        digits[digit_count++] = (char)(digit < 10 ? '0' + digit : (uppercase ? 'A' : 'a') + digit - 10);
        value /= base;
    } while (value != 0 && digit_count < (i32)sizeof(digits));

    i32 prefix_length = prefix ? (i32)strlen(prefix) : 0;
    i32 sign_length = negative ? 1 : 0;
    i32 total_length = sign_length + prefix_length + digit_count;
    i32 padding = width > total_length ? width - total_length : 0;
    char pad_char = zero_pad && !left_align ? '0' : ' ';

    if (!left_align && pad_char == ' ')
        format_put_repeat(state, ' ', padding);
    if (negative)
        format_put_char(state, '-');
    for (i32 i = 0; i < prefix_length; ++i)
        format_put_char(state, prefix[i]);
    if (!left_align && pad_char == '0')
        format_put_repeat(state, '0', padding);
    for (i32 i = digit_count - 1; i >= 0; --i)
        format_put_char(state, digits[i]);
    if (left_align)
        format_put_repeat(state, ' ', padding);
}

static inline i32 vsnprintf(char* buffer, usize capacity, char const* format, va_list args)
{
    struct format_state state = { buffer, capacity, 0 };

    if (!format) {
        if (buffer && capacity > 0)
            buffer[0] = '\0';
        return 0;
    }

    for (usize i = 0; format[i] != '\0'; ++i) {
        if (format[i] != '%') {
            format_put_char(&state, format[i]);
            continue;
        }

        ++i;
        if (format[i] == '\0')
            break;

        i32 left_align = 0;
        i32 zero_pad = 0;
        for (;;) {
            if (format[i] == '-') {
                left_align = 1;
                ++i;
                continue;
            }
            if (format[i] == '0') {
                zero_pad = 1;
                ++i;
                continue;
            }
            break;
        }

        i32 width = 0;
        while (format[i] >= '0' && format[i] <= '9') {
            width = width * 10 + (format[i] - '0');
            ++i;
        }

        i32 length_modifier = 0;
        if (format[i] == 'l') {
            length_modifier = 1;
            ++i;
            if (format[i] == 'l') {
                length_modifier = 2;
                ++i;
            }
        } else if (format[i] == 'z') {
            length_modifier = 3;
            ++i;
        }

        switch (format[i]) {
        case '%':
            format_put_char(&state, '%');
            break;
        case 'c':
            format_put_char(&state, (char)va_arg(args, i32));
            break;
        case 's':
            format_put_string(&state, va_arg(args, char const*), width, left_align);
            break;
        case 'd':
        case 'i': {
            i64 value = 0;
            if (length_modifier == 2)
                value = va_arg(args, long long);
            else if (length_modifier == 1)
                value = va_arg(args, long);
            else if (length_modifier == 3)
                value = va_arg(args, isize);
            else
                value = va_arg(args, i32);
            u64 magnitude = value < 0 ? (u64)(-(value + 1)) + 1u : (u64)value;
            format_put_unsigned(&state, magnitude, 10, 0, value < 0, 0, width, zero_pad, left_align);
            break;
        }
        case 'u': {
            u64 value = 0;
            if (length_modifier == 2)
                value = va_arg(args, unsigned long long);
            else if (length_modifier == 1)
                value = va_arg(args, unsigned long);
            else if (length_modifier == 3)
                value = va_arg(args, usize);
            else
                value = va_arg(args, u32);
            format_put_unsigned(&state, value, 10, 0, 0, 0, width, zero_pad, left_align);
            break;
        }
        case 'x': {
            u64 value = 0;
            if (length_modifier == 2)
                value = va_arg(args, unsigned long long);
            else if (length_modifier == 1)
                value = va_arg(args, unsigned long);
            else if (length_modifier == 3)
                value = va_arg(args, usize);
            else
                value = va_arg(args, u32);
            format_put_unsigned(&state, value, 16, 0, 0, 0, width, zero_pad, left_align);
            break;
        }
        case 'X': {
            u64 value = 0;
            if (length_modifier == 2)
                value = va_arg(args, unsigned long long);
            else if (length_modifier == 1)
                value = va_arg(args, unsigned long);
            else if (length_modifier == 3)
                value = va_arg(args, usize);
            else
                value = va_arg(args, u32);
            format_put_unsigned(&state, value, 16, 1, 0, 0, width, zero_pad, left_align);
            break;
        }
        case 'p':
            format_put_unsigned(&state, (uptr)va_arg(args, void*), 16, 0, 0, "0x", width, zero_pad, left_align);
            break;
        default:
            format_put_char(&state, '%');
            format_put_char(&state, format[i]);
            break;
        }
    }

    if (buffer && capacity > 0) {
        usize terminator_index = state.length < capacity ? state.length : capacity - 1;
        buffer[terminator_index] = '\0';
    }

    return state.length > (usize)INT32_MAX ? INT32_MAX : (i32)state.length;
}

static inline i32 snprintf(char* buffer, usize capacity, char const* format, ...)
{
    va_list args;
    va_start(args, format);
    i32 result = vsnprintf(buffer, capacity, format, args);
    va_end(args);
    return result;
}

static inline i32 sprintf(char* buffer, char const* format, ...)
{
    va_list args;
    va_start(args, format);
    i32 result = vsnprintf(buffer, (usize)-1, format, args);
    va_end(args);
    return result;
}

#ifdef __cplusplus

template<typename To, typename From>
inline To cast(From const& object)
{
    To out {};
#ifdef TGE_DIRECT_HANDLES_ABI
    out.class_id = object.class_id;
    out.handle = object.handle;
#else
    out.vtbl = reinterpret_cast<decltype(out.vtbl)>(object.vtbl);
    out.handle = object.handle;
#endif
    return out;
}

template<typename T>
T&& move(T& value)
{
    return static_cast<T&&>(value);
}

} // namespace util

} // namespace tge
#endif
