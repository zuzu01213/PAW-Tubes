<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 mb-4">
                <x-category-tabs>
                    No Categories
                </x-category-tabs>
            </div>

            <div class="space-y-4 text-gray-900">
                @forelse ($posts as $post)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                        @if ($post->category)
                            <span class="badge text-bg-secondary mb-2">
                                {{ $post->category->name }}
                            </span>
                        @endif

                        <x-post-item :post="$post" />
                    </div>
                @empty
                    <div class="alert alert-secondary text-center mb-0" role="alert">
                        Belum ada artikel yang dipublikasikan.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $posts->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
