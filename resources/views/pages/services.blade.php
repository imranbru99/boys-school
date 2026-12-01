@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northforge offers Boys Campus Tour, Boys School Enrollment, Brotherhood & Leadership Block, Parent Mentorship Conference, After-School Athletics Lab, and Summer Boys Leadership Camp across Andover, North Andover, Lawrence, Lowell & Merrimack Valley MA.</p>
        <div class="grid-3">
            @foreach([
                ['boys-campus-tour','Boys Campus Tour','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['boys-school-enrollment','Boys School Enrollment','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['brotherhood-leadership-block','Brotherhood & Leadership Block','https://images.unsplash.com/photo-1581091226825-a6eabb98d507?auto=format&fit=crop&w=1600&q=80'],
                ['parent-mentorship-conference','Parent Mentorship Conference','https://images.unsplash.com/photo-1535955493602-81f814ecf10e?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-athletics-lab','After-School Athletics Lab','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['summer-boys-leadership-camp','Summer Boys Leadership Camp','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
