<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:atom="http://w3.org">
    <channel>
        <title>Team Lead Josh's Guidelines for Retail Customers</title>
        <link>{{ url('/') }}</link>
        <description>Team Lead Josh's Rules are the ones that don't really exist, but seem like they must, to explain what we're seeing in the picture.</description>
        <language>en-us</language>
        <lastBuildDate>{{ ($rules->first()?->created_at ?? now())->toRssString() }}</lastBuildDate>
        <atom:link href="{{ route('feed') }}" rel="self" type="application/rss+xml" />

        @foreach ($rules as $rule)
            <item>
                <title><![CDATA[{{ $rule->policy_code }} — Rule {{ $rule->rule_number }}: {{ $rule->title }}]]></title>
                <link>{{ route('rules.show', $rule) }}</link>
                <guid isPermaLink="true">{{ route('rules.show', $rule) }}</guid>
                <pubDate>{{ $rule->created_at->toRssString() }}</pubDate>
                @if ($rule->department)
                    <category><![CDATA[{{ $rule->department }}]]></category>
                @endif
                <description><![CDATA[
                    @if ($rule->photo_path)
                        <p><img src="{{ asset('storage/' . $rule->photo_path) }}" alt="Field evidence for Rule {{ $rule->rule_number }}" /></p>
                    @endif
                    @if ($rule->department)
                        <p><strong>DEPT:</strong> {{ $rule->department }}</p>
                    @endif
                    <p>{{ $rule->body }}</p>
                    @if ($rule->field_note)
                        <p><strong>[{{ $rule->field_note_label ?: 'FIELD NOTE' }}]:</strong> {{ $rule->field_note }}</p>
                    @endif
                ]]></description>
                @if ($rule->photo_path)
                    @php
                        $ext = strtolower(pathinfo($rule->photo_path, PATHINFO_EXTENSION));
                        $mime = match ($ext) {
                            'png' => 'image/png',
                            'webp' => 'image/webp',
                            'gif' => 'image/gif',
                            default => 'image/jpeg',
                        };
                    @endphp
                    <enclosure url="{{ asset('storage/' . $rule->photo_path) }}" type="{{ $mime }}" />
                @endif
            </item>
        @endforeach
    </channel>
</rss>