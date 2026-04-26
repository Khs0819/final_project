@extends('front.layout.master')

@section('title', __('website.blogs') . ' | ' . env('APP_NAME'))

@section('css')
    <style>
        .blogs-hero {
            background: linear-gradient(135deg, #27ae60 0%, #1e8449 100%);
            padding: 60px 20px 40px;
            text-align: center;
            color: #fff;
        }

        .blogs-hero h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
        }

        .blogs-hero p {
            font-size: 1rem;
            opacity: 0.85;
        }

        .blogs-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            padding: 60px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .blog-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            width: 340px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .blog-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .blog-image {
            position: relative;
            height: 210px;
            overflow: hidden;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .blog-card:hover .blog-image img {
            transform: scale(1.05);
        }

        .blog-date {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(39, 174, 96, 0.9);
            color: #fff;
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .blog-content {
            padding: 20px;
        }

        .blog-content h3 {
            font-size: 17px;
            color: #222;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .blog-content p {
            font-size: 14px;
            color: #777;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .blog-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            background-color: #27ae60;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.3s;
        }

        .blog-btn:hover {
            background-color: #1e8449;
            color: #fff;
        }

        .blogs-pagination {
            display: flex;
            justify-content: center;
            padding: 0 20px 60px;
        }

        .blogs-pagination .pagination {
            gap: 6px;
        }

        .blogs-pagination .page-link {
            border-radius: 6px;
            color: #27ae60;
            border-color: #27ae60;
        }

        .blogs-pagination .page-item.active .page-link {
            background-color: #27ae60;
            border-color: #27ae60;
            color: #fff;
        }

        @if (app()->getLocale() == 'ar')
            .blog-date {
                left: auto;
                right: 12px;
            }
        @endif
    </style>
@endsection

@section('content')

    <div class="blogs-hero">
        <h1>{{ __('website.blogs') }}</h1>
        <p>{{ __('website.blogs_desc') }}</p>
    </div>

    <div class="blogs-grid">
        @forelse ($blogs as $blog)
            <div class="blog-card">
                <div class="blog-image">
                    <img src="{{ $blog->image_url }}" alt="{{ $blog->trans_title }}">
                    <span class="blog-date">{{ $blog->created_at->format('M d, Y') }}</span>
                </div>
                <div class="blog-content">
                    <h3>{{ $blog->trans_title }}</h3>
                    <p>{{ Str::words(strip_tags($blog->trans_description), 20, '...') }}</p>
                    <a href="{{ route('front.blog', $blog->slug) }}" class="blog-btn">
                        {{ __('website.read_more') }}
                        <i class='bx bx-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}-arrow-alt'></i>
                    </a>
                </div>
            </div>
        @empty
            <div style="text-align:center; padding:60px 20px; width:100%;">
                <i class="fa-regular fa-newspaper"
                    style="font-size:3rem; color:#ccc; display:block; margin-bottom:16px;"></i>
                <h3 style="color:#888;">No blog posts yet.</h3>
            </div>
        @endforelse
    </div>

    @if ($blogs->hasPages())
        <div class="blogs-pagination">
            {{ $blogs->links() }}
        </div>
    @endif

@endsection
