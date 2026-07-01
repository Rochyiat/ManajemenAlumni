<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-bell fs-5 text-primary"></i>
            <h1 class="h5 mb-0 fw-semibold">Pusat Notifikasi</h1>
            @if($unreadCount > 0)
                <span class="badge bg-danger">{{ $unreadCount }} belum dibaca</span>
            @endif
        </div>
    </x-slot>

    <div class="container-fluid py-3">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Actions bar --}}
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <p class="text-muted mb-0" style="font-size:.83rem;">
                        Total {{ $notifications->total() }} notifikasi
                    </p>
                    @if($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-check2-all me-1"></i>Tandai Semua Dibaca
                        </button>
                    </form>
                    @endif
                </div>

                {{-- Notification list --}}
                <div class="card border-0 shadow-sm" style="border-radius:12px; overflow:hidden;">
                    @forelse($notifications as $notif)
                    @php $d = $notif->data; $isUnread = is_null($notif->read_at); @endphp
                    <div class="d-flex align-items-start gap-3 px-4 py-3 border-bottom {{ $isUnread ? 'bg-primary bg-opacity-5' : '' }}"
                         style="transition: background .15s;">
                        {{-- Icon --}}
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                             style="width:42px; height:42px; font-size:1.1rem; background: rgba(var(--bs-{{ $d['color'] ?? 'secondary' }}-rgb), .12); color: var(--bs-{{ $d['color'] ?? 'secondary' }})">
                            <i class="bi {{ $d['icon'] ?? 'bi-bell' }}"></i>
                        </div>

                        {{-- Content --}}
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-semibold" style="font-size:.85rem;">{{ $d['title'] ?? 'Notifikasi' }}</span>
                                @if($isUnread)
                                <span class="d-inline-block rounded-circle bg-primary flex-shrink-0" style="width:7px;height:7px;"></span>
                                @endif
                            </div>
                            <p class="text-muted mb-1" style="font-size:.8rem; line-height:1.5;">{{ $d['message'] ?? '' }}</p>
                            <div class="d-flex align-items-center gap-3">
                                <span class="text-muted" style="font-size:.72rem;">
                                    <i class="bi bi-clock me-1"></i>{{ $notif->created_at->diffForHumans() }}
                                </span>
                                @if(isset($d['url']))
                                <form method="POST" action="{{ route('notifications.read', $notif->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-link p-0 text-primary" style="font-size:.75rem; text-decoration:none;">
                                        <i class="bi bi-arrow-right me-1"></i>Lihat Detail
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex flex-column align-items-end gap-2 flex-shrink-0">
                            @if($isUnread)
                            <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 text-success" style="font-size:.75rem; text-decoration:none;" title="Tandai dibaca">
                                    <i class="bi bi-check-circle fs-6"></i>
                                </button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('notifications.destroy', $notif->id) }}" onsubmit="return confirm('Hapus notifikasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link p-0 text-danger" style="font-size:.75rem; text-decoration:none;" title="Hapus">
                                    <i class="bi bi-trash3 fs-6"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="bi bi-bell-slash display-4 text-muted d-block mb-3"></i>
                        <h6 class="text-muted fw-semibold">Tidak ada notifikasi</h6>
                        <p class="text-muted" style="font-size:.83rem;">Semua notifikasi akan muncul di sini.</p>
                    </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($notifications->hasPages())
                <div class="mt-4 d-flex justify-content-center">
                    {{ $notifications->links() }}
                </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
