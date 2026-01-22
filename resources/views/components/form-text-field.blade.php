@props(['name', 'label', 'type' => 'text', 'value' => null])

<tr>
  <td class="py-1">
    <label for="{{ $name }}">{{ $label }}</label>
  </td>
  <td class="py-1 pl-4">
    <input
      id="{{ $name }}"
      name="{{ $name }}"
      type="{{ $type }}"
      value="{{ $value }}"
      class="px-2 border"
    />
  </td>
</tr>
