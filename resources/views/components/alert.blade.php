<div {{ $attributes->merge(['class' => 'alert text-center d-block py-2']) }}>
    {{ isset($text) ? __($text) : ''  }}
</div>