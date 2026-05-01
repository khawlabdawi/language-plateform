@extends('layouts.master')

@section('title', __('messages.lessons') . ' - ' . (LaravelLocalization::getCurrentLocale() == 'ar' ? $course->title_ar : $course->title_en))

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

    /* إعادة تعريف ألوان Bootstrap لتتناسب مع الموقع */
    .bg-primary {
        background: linear-gradient(135deg, var(--main), var(--light)) !important;
    }
    .btn-primary {
        background: var(--main);
        border-color: var(--main);
    }
    .btn-primary:hover {
        background: var(--main-dark);
        border-color: var(--main-dark);
        transform: translateY(-2px);
    }
    .btn-secondary {
        background: var(--light);
        border-color: var(--light);
        color: var(--main);
    }
    .btn-secondary:hover {
        background: var(--main);
        border-color: var(--main);
        color: white;
    }
    .btn-success {
        background: var(--yellow);
        border-color: var(--yellow);
        color: var(--main-dark);
    }
    .btn-success:hover {
        background: #e6a800;
        border-color: #e6a800;
        transform: translateY(-2px);
    }
    .btn-info, .btn-warning, .btn-danger {
        transition: all 0.2s ease;
        border-radius: 40px;
    }
    .btn-info:hover, .btn-warning:hover, .btn-danger:hover {
        transform: translateY(-2px);
    }

    /* بطاقة المحتوى الرئيسية */
    .lessons-card {
        background: rgba(255,255,255,0.96);
        backdrop-filter: blur(4px);
        border-radius: 40px;
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(166,197,215,0.3);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .lessons-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }
    .lessons-card .card-header {
        background: linear-gradient(135deg, var(--main), var(--light));
        padding: 1.2rem 1.8rem;
        border-bottom: none;
    }
    .lessons-card .card-header h4 {
        font-weight: 800;
        letter-spacing: -0.3px;
    }
    .lessons-card .card-body {
        padding: 1.8rem;
    }

    /* تنسيق قائمة الدروس بشكل يشبه بطاقات الموقع الرئيسي */
    .lesson-item {
        background: white;
        border-radius: 28px;
        padding: 1.2rem 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.25s ease;
        border: 1px solid rgba(166,197,215,0.4);
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }
    .lesson-item:hover {
        transform: translateX(-5px) translateY(-2px);
        box-shadow: 0 15px 30px rgba(7,13,130,0.08);
        border-color: var(--light);
    }
    .lesson-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: var(--main);
        color: white;
        border-radius: 40px;
        font-weight: 700;
        font-size: 0.9rem;
        margin-left: 12px;
    }
    .lesson-title {
        font-weight: 700;
        font-size: 1.1rem;
        color: #1e293b;
    }
    .badge-free {
        background: var(--yellow);
        color: var(--main-dark);
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
    }
    .lesson-meta {
        display: flex;
        gap: 10px;
        margin-top: 12px;
        flex-wrap: wrap;
    }
    .lesson-meta .badge {
        background: rgba(7,13,130,0.08);
        color: var(--main);
        font-weight: 500;
        padding: 6px 14px;
        border-radius: 40px;
        font-size: 0.8rem;
    }
    .lesson-actions {
        display: flex;
        gap: 8px;
    }
    .btn-icon-sm {
        padding: 6px 16px;
        border-radius: 40px;
        font-size: 0.8rem;
        font-weight: 600;
        transition: all 0.2s;
    }
    @media (max-width: 768px) {
        .lesson-item .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 12px;
        }
        .lesson-actions {
            margin-top: 8px;
            width: 100%;
            justify-content: flex-start;
        }
        .lessons-card .card-header {
            padding: 1rem 1.2rem;
        }
    }
</style>
@endsection

@section('content')
<div class="row mb-5">
    <div class="col-md-8">
        <h2 class="fw-bold" style="color: var(--main-dark);">
            <i class="fas fa-book" style="color: var(--main);"></i> {{ __('messages.lessons') }}: 
            <span style="background: linear-gradient(135deg, var(--main), var(--light)); -webkit-background-clip: text; background-clip: text; color: transparent;">
                {{ LaravelLocalization::getCurrentLocale() == 'ar' ? $course->title_ar : $course->title_en }}
            </span>
        </h2>
        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-secondary mt-2 rounded-pill">
            <i class="fas fa-arrow-right"></i> {{ __('messages.back_to_course') }}
        </a>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <a href="{{ route('courses.lessons.create', $course->id) }}" class="btn btn-success rounded-pill shadow-sm">
            <i class="fas fa-plus"></i> {{ __('messages.add_new_lesson') }}
        </a>
    </div>
</div>

<div class="card lessons-card">
    <div class="card-header text-white">
        <h4 class="mb-0">
            <i class="fas fa-list-ol"></i> {{ __('messages.lessons_list') }}
        </h4>
    </div>
    <div class="card-body">
        @if($lessons->count() > 0)
            <div class="lessons-list">
                @foreach($lessons as $index => $lesson)
                    <div class="lesson-item">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="lesson-number">{{ $index + 1 }}</span>
                                <span class="lesson-title">{{ LaravelLocalization::getCurrentLocale() == 'ar' ? $lesson->title_ar : $lesson->title_en }}</span>
                                @if($lesson->is_free_lesson)
                                    <span class="badge-free">
                                        <i class="fas fa-gift"></i> {{ __('messages.free_lesson') }}
                                    </span>
                                @endif
                            </div>
                            <div class="lesson-actions">
                                <a href="{{ route('courses.lessons.show', [$course->id, $lesson->id]) }}" class="btn btn-info btn-icon-sm text-white">
                                    <i class="fas fa-eye"></i> {{ __('messages.view') }}
                                </a>
                                <a href="{{ route('courses.lessons.edit', [$course->id, $lesson->id]) }}" class="btn btn-warning btn-icon-sm text-dark">
                                    <i class="fas fa-edit"></i> {{ __('messages.edit') }}
                                </a>
                                <form action="{{ route('courses.lessons.destroy', [$course->id, $lesson->id]) }}" method="POST" class="d-inline" onsubmit="return confirm(__('messages.are_you_sure'))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-icon-sm">
                                        <i class="fas fa-trash"></i> {{ __('messages.delete') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                        @if($lesson->video_url || $lesson->file_url)
                            <div class="lesson-meta">
                                @if($lesson->video_url)
                                    <span class="badge">
                                        <i class="fas fa-video"></i> {{ __('messages.video') }}
                                    </span>
                                @endif
                                @if($lesson->file_url)
                                    <span class="badge">
                                        <i class="fas fa-file"></i> {{ __('messages.files') }}
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info text-center rounded-pill" style="background: rgba(166,197,215,0.2); border: 1px solid var(--light); color: var(--main-dark);">
                <i class="fas fa-info-circle"></i> {{ __('messages.no_lessons') }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    // أي سكريبت إضافي إذا احتاجته الصفحة (مثل تأكيد الحذف)
    document.addEventListener('DOMContentLoaded', function() {
        // يمكنك إضافة أي تأثيرات إضافية هنا إذا أردت
    });
</script>
@endsection