<x-layout :title="$title">

    <!-- Your Content Here -->
    <p>Welcome to My Home Page</p>
    <div class="flex mt-4">
        @for ($i = 1; $i <= 10; $i++)
            <div class="w-8 h-8 bg-teal-500 text-white p-0 me-1 text-xs grid place-items-center">
                {{ $i }}</div>
        @endfor
    </div>

</x-layout>
