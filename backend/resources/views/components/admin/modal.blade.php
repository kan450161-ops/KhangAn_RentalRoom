@props([
    'id',
    'title' => '',
    'maxWidth' => 'max-w-lg',
])

<div
    id="{{ $id }}"
    data-modal
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4"
    onclick="if (event.target === this) closeModal('{{ $id }}')"
>
    <div class="max-h-[90vh] w-full {{ $maxWidth }} overflow-y-auto rounded-xl bg-white shadow-xl">
        <div class="sticky top-0 flex items-center justify-between border-b border-[#E6E1D6] bg-white px-6 py-4">
            <h2 id="{{ $id }}-title" class="text-lg font-semibold text-[#1F1F1D]">
                {{ $title }}
            </h2>

            <button
                type="button"
                onclick="closeModal('{{ $id }}')"
                class="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
            >
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>

        <div class="p-6">
            {{ $slot }}
        </div>
    </div>
</div>
