@extends('layouts.app')
@section('title', 'الإشعارات')
@section('content')
    <div class="container page-pad">
        <div class="page-head">
            <div>
                <h1>الإشعارات والتنبيهات</h1>
                <p>تحديثات حالة إعلاناتك وحجوزاتك وطلباتك.</p>
            </div>
        </div>

        @if ($notifications->count())
            <div class="notifications-list" style="display: flex; flex-direction: column; gap: 1rem;">
                @foreach ($notifications as $notification)
                    <div class="card"
                        style="padding: 1.25rem; border-right: 4px solid {{ is_null($notification->read_at) ? '#2563eb' : '#cbd5e1' }};">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                            <div>
                                <h3 style="margin: 0 0 0.5rem 0; font-size: 1.1rem;">
                                    {{ $notification->data['title'] ?? 'إشعار جديد' }}
                                </h3>
                                <p style="margin: 0 0 0.75rem 0; color: #475569;">
                                    {{ $notification->data['body'] ?? '' }}
                                </p>
                                <small style="color: #94a3b8;">
                                    {{ $notification->created_at->diffForHumans() }}
                                </small>
                            </div>

                            <div style="display: flex; gap: 0.5rem; align-items: center;">
                                @if (!empty($notification->data['url']))
                                    <a href="{{ $notification->data['url'] }}" class="btn primary">
                                        عرض التفاصيل
                                    </a>
                                @endif

                                @if (is_null($notification->read_at))
                                    <form method="POST"
                                        action="{{ route('account.notifications.read', $notification->id) }}">
                                        @csrf
                                        <button type="submit" class="btn secondary">
                                            تعليم كمقروء
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination-wrap" style="margin-top: 1.5rem;">
                {{ $notifications->links('pagination::tailwind') }}
            </div>
        @else
            <div class="empty-state">
                <h2>لا توجد إشعارات حالياً</h2>
                <a href="{{ url('/account') }}" class="btn primary">العودة لحسابي</a>
            </div>
        @endif
    </div>
@endsection
