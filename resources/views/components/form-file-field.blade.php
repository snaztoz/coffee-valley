@props(['name', 'label'])

<tr>
  <td class="py-1">
    <label for="{{ $name }}">{{ $label }}</label>
  </td>
  <td class="py-1 pl-4 flex gap-2">
    <label for="{{ $name }}" class="block w-32 border border-black text-white">.</label>
    <input
      id="{{ $name }}"
      name="{{ $name }}"
      type="file"
      class="px-2 border border-neutral-400 bg-neutral-200"
    />
  </td>
</tr>
