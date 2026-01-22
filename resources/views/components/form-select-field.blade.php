@props(['name', 'label', 'options', 'value' => null])

<tr>
  <td class="py-1">
    <label for="{{ $name }}">{{ $label }}</label>
  </td>
  <td class="py-1 pl-4">
    <select id="{{ $name }}" name="{{ $name }}" class="px-2 border">
      @foreach ($options as $optionValue => $text)
        <option
          value="{{ $optionValue }}"
          selected="{{ $value == $optionValue }}"
        >
          {{ $text }}
        </option>
      @endforeach
    </select>
  </td>
</tr>
