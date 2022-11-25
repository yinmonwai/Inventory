<td
    {{ $attributes->merge([
        'class' => 'px-1 py-1 text-xs border-dotted-b',
        // 'colspan',
        // 'rowspan',
        // 'align',
        // 'valign',
    ]) }}>
    {{ $slot }}</td>
