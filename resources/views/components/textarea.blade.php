@props(['label' => null, 'name', 'required' => false, 'rows' => 4, 'hint' => null])

<div>
    @if ($label)
        <label for="{{ $name }}" class="form-label">
            {{ $label }}
            @if ($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($required) required @endif
        {{ $attributes->except('value')->merge(['class' => 'form-input'.($errors->has($name) ? ' border-red-500 dark:border-red-500' : '')]) }}
    >{{ old($name, $attributes->get('value')) }}</textarea>

    @if ($hint)
        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>
