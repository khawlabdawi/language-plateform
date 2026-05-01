@extends('layouts.master')

@section('title', LaravelLocalization::getCurrentLocale() == 'ar' ? $lesson->title_ar : $lesson->title_en)

@section('styles')
<style>
    :root {
        --main: #070D82;
        --main-dark: #050a5c;
        --light: #A6C5D7;
        --yellow: #FFC107;
        --bg-light: #F6F7FF;
        --shadow-sm: 0 10px 20px rgba(0,0,0,0.05);
        --shadow-hover: 0 20px 30px rgba(7,13,130,0.1);
    }

    /* تنسيق الأزرار العامة */
    .btn-secondary, .btn-outline-primary, .btn-primary, .btn-warning, .btn-success, .btn-danger {
        border-radius: 40px;
        padding: 8px 22px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-secondary {
        background: var(--light);
        border-color: var(--light);
        color: var(--main-dark);
    }
    .btn-secondary:hover {
        background: var(--main);
        border-color: var(--main);
        color: white;
        transform: translateY(-2px);
    }
    .btn-outline-primary {
        border-color: var(--main);
        color: var(--main);
    }
    .btn-outline-primary:hover {
        background: var(--main);
        color: white;
        transform: translateY(-2px);
    }
    .btn-primary {
        background: var(--main);
        border-color: var(--main);
        color: white;
    }
    .btn-primary:hover {
        background: var(--main-dark);
        transform: translateY(-2px);
    }
    .btn-warning {
        background: var(--yellow);
        border-color: var(--yellow);
        color: var(--main-dark);
    }
    .btn-warning:hover {
        background: #e6a800;
        transform: translateY(-2px);
    }
    .btn-success {
        background: var(--yellow);
        border-color: var(--yellow);
        color: var(--main-dark);
    }
    .btn-success:hover {
        background: #e6a800;
        transform: translateY(-2px);
    }
    .btn-danger {
        background: #dc3545;
        border-color: #dc3545;
    }
    .btn-danger:hover {
        transform: translateY(-2px);
    }

    /* البطاقة الرئيسية للدرس */
    .lesson-card {
        background: rgba(255,255,255,0.96);
        backdrop-filter: blur(4px);
        border-radius: 40px;
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(166,197,215,0.3);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .lesson-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }
    .lesson-card .card-header {
        background: linear-gradient(135deg, var(--main), var(--light));
        padding: 1.5rem;
        border-bottom: none;
    }
    .lesson-card .card-header h3 {
        font-weight: 800;
        letter-spacing: -0.3px;
        margin-bottom: 0.25rem;
    }
    .lesson-card .card-body {
        padding: 2rem;
    }

    /* بطاقة الدرس المباشر (Live) */
    .live-card {
        background: rgba(255,255,255,0.96);
        border-radius: 32px;
        overflow: hidden;
        border: 1px solid rgba(166,197,215,0.4);
        margin-bottom: 1.5rem;
    }
    .live-card .card-header {
        background: linear-gradient(135deg, #dc3545, #ff6b6b);
        padding: 1rem 1.5rem;
    }
    .alert-live {
        background: rgba(220,53,69,0.15);
        border: 1px solid #dc3545;
        border-radius: 60px;
        color: #dc3545;
        font-weight: 600;
    }
    .alert-upcoming {
        background: rgba(166,197,215,0.2);
        border: 1px solid var(--light);
        border-radius: 60px;
        color: var(--main-dark);
    }
    .alert-ended {
        background: rgba(0,0,0,0.05);
        border: 1px solid #dee2e6;
        border-radius: 60px;
    }

    /* فيديو */
    .video-wrapper {
        background: #000;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }
    .ratio-16x9 {
        position: relative;
        padding-bottom: 56.25%;
        height: 0;
    }
    .ratio-16x9 iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    /* ملفات الدرس */
    .file-card {
        background: rgba(166,197,215,0.1);
        border-radius: 28px;
        padding: 1rem;
        text-align: center;
    }

    /* زر إكمال الدرس */
    .complete-btn {
        background: var(--yellow);
        color: var(--main-dark);
        border-radius: 60px;
        padding: 12px 34px;
        font-weight: 800;
        transition: all 0.2s;
    }
    .complete-btn:hover {
        background: #e6a800;
        transform: scale(1.02);
    }

    /* شعار النبض للحصة المباشرة */
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.3; }
        100% { opacity: 1; }
    }
    .pulse-dot {
        animation: pulse 1s infinite;
    }

    @media (max-width: 768px) {
        .lesson-card .card-body {
            padding: 1.2rem;
        }
        .btn-secondary, .btn-outline-primary, .btn-primary {
            margin-bottom: 8px;
        }
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- شريط الأزرار العلوية -->
        <div class="mb-4 d-flex flex-wrap gap-2">
            <a href="{{ route('courses.lessons.index', $course->id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> {{ __('messages.back_to_lessons') }}
            </a>
            <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-primary">
                <i class="fas fa-info-circle"></i> {{ __('messages.course_details') }}
            </a>
            @if(auth()->user() && auth()->user()->isAdmin())
                <a href="{{ route('courses.lessons.index', $course->id) }}" class="btn btn-primary">
                    <i class="fas fa-cog"></i> {{ __('messages.manage_lessons') }}
                </a>
            @endif
        </div>

        <!-- بطاقة الدرس الرئيسية -->
        <div class="lesson-card card">
            <div class="card-header text-white">
                <h3 class="mb-0">{{ LaravelLocalization::getCurrentLocale() == 'ar' ? $lesson->title_ar : $lesson->title_en }}</h3>
                @if($lesson->title_en && LaravelLocalization::getCurrentLocale() == 'ar')
                    <h6 class="mb-0 text-light mt-1">{{ $lesson->title_en }}</h6>
                @endif
                @if($lesson->title_ar && LaravelLocalization::getCurrentLocale() == 'en')
                    <h6 class="mb-0 text-light mt-1">{{ $lesson->title_ar }}</h6>
                @endif
            </div>
            <div class="card-body">
                <!-- معلومات التسجيل (للاختبار) -->
                <div class="alert alert-info rounded-pill mb-4" style="background: rgba(166,197,215,0.2); border: 1px solid var(--light); color: var(--main-dark);">
                    <strong><i class="fas fa-info-circle"></i> {{ __('messages.enrollment_status') }}:</strong> 
                    {{ $isEnrolled ? '✅ ' . __('messages.enrolled') : '❌ ' . __('messages.not_enrolled') }}
                </div>

                <!-- الدرس المباشر (Live) -->
                @if($lesson->is_live)
                    <div class="live-card">
                        <div class="card-header text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-broadcast-tower"></i> {{ __('messages.live_lesson') }}
                            </h5>
                        </div>
                        <div class="card-body text-center">
                            @php
                                $status = $lesson->getLiveStatusAttribute();
                            @endphp
                            @if($status == 'live_now')
                                <div class="alert alert-live mb-3">
                                    <i class="fas fa-circle text-danger me-2 pulse-dot" style="font-size: 12px;"></i>
                                    <strong>{{ __('messages.live_now') }}</strong>
                                </div>
                                <a href="{{ $lesson->live_join_url }}" class="btn btn-danger btn-lg rounded-pill px-5" target="_blank">
                                    <i class="fas fa-video"></i> {{ __('messages.join_live_lesson') }}
                                </a>
                            @elseif($status == 'upcoming')
                                <div class="alert alert-upcoming mb-3">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    <strong>{{ __('messages.live_upcoming') }}</strong>
                                    @if($lesson->live_start_time)
                                        <br><span class="small">{{ __('messages.live_start_at') }}: {{ $lesson->live_start_time->format('Y-m-d H:i') }}</span>
                                    @endif
                                </div>
                                <button class="btn btn-secondary btn-lg rounded-pill" disabled>
                                    <i class="fas fa-clock"></i> {{ __('messages.waiting_for_start') }}
                                </button>
                            @else
                                <div class="alert alert-ended mb-3">
                                    <i class="fas fa-archive me-2"></i> {{ __('messages.live_ended') }}
                                </div>
                            @endif
                            <div class="mt-3">
                                <small class="text-muted">{{ __('messages.live_platform_label') }}: {{ ucfirst($lesson->live_platform) }}</small>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- الفيديو المسجل -->
                @if($lesson->video_url)
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-video" style="color: var(--main);"></i> {{ __('messages.video_lesson') }}</h5>
                        <div class="video-wrapper">
                            <div class="ratio-16x9">
                                @php
                                    $videoUrl = $lesson->video_url;
                                    if (strpos($videoUrl, 'youtube.com/watch?v=') !== false) {
                                        $videoId = substr($videoUrl, strpos($videoUrl, 'v=') + 2);
                                        $videoUrl = 'https://www.youtube.com/embed/' . $videoId;
                                    } elseif (strpos($videoUrl, 'youtu.be/') !== false) {
                                        $videoId = substr($videoUrl, strpos($videoUrl, 'be/') + 3);
                                        $videoUrl = 'https://www.youtube.com/embed/' . $videoId;
                                    } elseif (strpos($videoUrl, 'vimeo.com') !== false) {
                                        $videoId = substr($videoUrl, strrpos($videoUrl, '/') + 1);
                                        $videoUrl = 'https://player.vimeo.com/video/' . $videoId;
                                    }
                                @endphp
                                <iframe src="{{ $videoUrl }}" class="embed-responsive-item" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- ملفات الدرس -->
                @if($lesson->file_url)
                    <div class="mb-4 file-card">
                        <h5 class="fw-bold"><i class="fas fa-paperclip"></i> {{ __('messages.lesson_files') }}</h5>
                        <a href="{{ $lesson->file_url }}" class="btn btn-outline-primary rounded-pill mt-2" target="_blank">
                            <i class="fas fa-download"></i> {{ __('messages.download_files') }}
                        </a>
                    </div>
                @endif

                <!-- رسالة الدرس المجاني -->
                @if($lesson->is_free_lesson)
                    <div class="alert alert-success rounded-pill text-center mb-4">
                        <i class="fas fa-gift"></i> {{ __('messages.free_lesson_message') }}
                    </div>
                @endif

                <!-- أزرار الأدمن -->
                @if(auth()->user() && auth()->user()->isAdmin())
                    <hr class="my-4">
                    <div class="text-end">
                        <a href="{{ route('courses.lessons.edit', [$course->id, $lesson->id]) }}" class="btn btn-warning rounded-pill">
                            <i class="fas fa-edit"></i> {{ __('messages.edit_lesson') }}
                        </a>
                    </div>
                @endif

                <!-- زر إكمال الدرس للطلاب -->
                @if(auth()->user() && !auth()->user()->isAdmin() && !$lesson->is_free_lesson)
                    <hr class="my-4">
                    <div class="text-center">
                        <form action="{{ route('enrollments.complete-lesson', $lesson->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn complete-btn btn-lg">
                                <i class="fas fa-check-circle"></i> {{ __('messages.mark_completed') }}
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection