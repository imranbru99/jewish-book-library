@extends('layouts.app')

@section('title', 'Sefarimshelf')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Sefarimshelf</h1>
        <p>Sefarimshelf shelves a sefer, the author, the subject, and who borrowed it from the shul library.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Library</a></div>
        <ul><li><strong>Title</strong> — recorded on each library row.</li><li><strong>Author</strong> — recorded on each library row.</li><li><strong>Subject</strong> — recorded on each library row.</li><li><strong>Borrowed</strong> — recorded on each library row.</li><li><strong>Borrower</strong> — recorded on each library row.</li><li><strong>Returned</strong> — recorded on each library row.</li><li><strong>Note</strong> — recorded on each library row.</li></ul>
    </div>
</section>
@endsection
