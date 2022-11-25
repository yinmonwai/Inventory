<td
    {{ $attributes->merge([
        'class' => 'px-1 py-1 text-xxs border-dotted-b',
        // 'colspan',
        // 'rowspan',
        // 'align',
        // 'valign',
    ]) }}>
    {{ $slot }}</td>
