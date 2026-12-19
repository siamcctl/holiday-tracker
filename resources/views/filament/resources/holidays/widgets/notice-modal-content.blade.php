<div class="space-y-4">
    @if ($holiday_notice)
    <div class="text-xs text-gray-500 dark:text-gray-400">
        Published on: {{ $holiday_notice->created_at?->format('d M, Y h:i A') }}
    </div>

    <div class="prose dark:prose-invert max-w-none text-sm text-gray-800 dark:text-gray-200">
        {{-- যদি নোটিশে HTML/RichEditor ডেটা থাকে তবে {!! $holiday_notice->description !!} ব্যবহার করুন --}}
        <!-- {!! nl2br(e($holiday_notice->comment)) !!} -->
        {!! str($holiday_notice->comment)->sanitizeHtml() !!}
    </div>
    @endif
</div>