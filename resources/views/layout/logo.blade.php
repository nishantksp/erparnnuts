<div class="flex items-center gap-4">
    <a href="{{ url('/') }}" class="flex items-center gap-4">
        <img
            src="{{ asset('assets/images/logo.jpg') }}"
            alt="ARN Nuts"
            width="50"
            height="50"
        >

        <span
            class="font-bold"
            x-tooltip="{
                content: 'ARN Nuts',
                theme: $store.theme,
                placement: 'bottom'
            }"
        >
            ARN Nuts
        </span>
    </a>
</div>
