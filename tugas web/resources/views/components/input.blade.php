@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-[#2563EB] focus:ring-[#2563EB] rounded-lg shadow-sm']) !!}>
