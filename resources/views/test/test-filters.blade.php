    <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full">

        <!-- Search -->
        <div class="flex items-center flex-1 bg-white rounded-lg px-3 py-2 shadow-sm w-full">
            <i class="fa-solid fa-magnifying-glass text-color_ABC4E5 mr-2"></i>
            <input
                id="exam-search"
                type="text"
                placeholder="Search test by name"
                class="bg-transparent border-none outline-none focus:ring-0 text-color_ABC4E5 placeholder:text-[#ABC4E5] w-full text-[15px]"
            />
        </div>

        <!-- Class Filter -->
        <div class="flex items-center bg-white rounded-lg px-3 py-2 shadow-sm w-full sm:w-auto">
            <select
                id="class-filter"
                class="bg-transparent border-none outline-none focus:ring-0 text-color_ABC4E5 cursor-pointer w-full text-[15px]"
            >
                <option value="">All Classes</option>
                @foreach($Classes as $class)
                    <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Book Filter -->
        <div class="flex items-center bg-white rounded-lg px-3 py-2 shadow-sm w-full sm:w-auto">
            <select
                id="book-filter"
                class="bg-transparent border-none outline-none focus:ring-0 text-color_ABC4E5 cursor-pointer w-full text-[15px]"
            >
                <option value="">All Books</option>
                @foreach($Books as $book)
                    <option value="{{ $book->id }}">{{ $book->name }}</option>
                @endforeach
            </select>
        </div>
    </div>


<script>
    $(document).ready(function() {
        // Trigger search whenever user types
        $('#exam-search').on('keyup', function () {
            applyFilters();
        });

        $('#class-filter').on('change', function () {
            let classId = $(this).val();
            let $bookFilter = $('#book-filter');

            // Reset book dropdown
            $bookFilter.html('<option value="">Loading...</option>');

            if (classId) {
                $.ajax({
                    url: `/get-books/${classId}`,
                    type: 'GET',
                    success: function (data) {
                        $bookFilter.empty().append('<option value="">All Books</option>');
                        $.each(data, function (index, book) {
                            $bookFilter.append(`<option value="${book.id}">${book.name}</option>`);
                        });
                    },
                    error: function () {
                        $bookFilter.html('<option value="">Error loading books</option>');
                    }
                });
            } else {
                $bookFilter.html('<option value="">All Books</option>');
            }

            applyFilters();
        });

        $('#book-filter').on('change', function () {
            applyFilters();
        });

        // Reusable function for applying all filters
        function applyFilters() {
            let classId = $('#class-filter').val() || null;
            let bookId = $('#book-filter').val() || null;
            let search = $('#exam-search').val() || null;

            $.ajax({
                url: `/filter-tests`,
                type: 'GET',
                data: { class_id: classId, book_id: bookId, search: search },
                success: function (data) {
                    $('.flex-1.overflow-y-auto').html(data);
                }
            });
        }
    });

</script>

