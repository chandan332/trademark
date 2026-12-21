{{--
    FAQ list plus its FAQPage structured data, built from one source.
    @param array $faqs  [question => answer]
--}}
<div class="faq mt-6">
    @foreach($faqs as $question => $answer)
        <details>
            <summary>{{ $question }}</summary>
            <p>{{ $answer }}</p>
        </details>
    @endforeach
</div>

<script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($faqs)->map(fn ($answer, $question) => [
            '@type' => 'Question',
            'name' => $question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
        ])->values(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_PRETTY_PRINT) !!}
</script>
