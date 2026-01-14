@extends('front.layout')
@section('content')
    <section class="py-20 bg-publication">
        <div class="container-fluid our-publications">
            <h3 class="pt-20 pb-30">Our Publications</h3>
            <div class="owl-carousel owl-carousel4">
                @if ($carousel)
                    @foreach ($carousel as $crousel_item)
                        <div class="our-publications-card">
                            <div class="publication-img">
                                <img loading="lazy" src="{{ Storage::url($crousel_item->image) }}" alt="Image Loading..." />
                            </div>
                            <div class="card-content">
                                <span class="featured">FEATURED PUBLICATION</span>
                                <h2>
                                    {{ $crousel_item->title }}
                                </h2>

                                <p>
                                    {!! $crousel_item->description !!}
                                </p>

                                <div class="pt-30"> <a
                                        href="{{ $crousel_item->doc ? Storage::url($crousel_item->doc) : 'javascript:void(0)' }}"
                                        {{ $crousel_item->doc ? 'target="_blank" rel="noopener noreferrer"' : '' }}
                                        class="btn-main">Read
                                        More</a></div>
                            </div>
                            <div class="dots-nav">
                                <div class="dot active"></div>
                                <div class="dot"></div>
                                <div class="dot"></div>
                            </div>
                        </div>
                    @endforeach
                @endif

                {{-- <div class="our-publications-card">
                    <img loading="lazy" src="{{ asset('front/assets/images/solar-panel.png') }}" alt="Solar Panels" />
                    <div class="card-content">
                        <span class="featured">FEATURED PUBLICATION</span>
                        <h2>
                            Is Privatisation a panacea for India's Electricity Distribution
                            Sector?
                        </h2>
                        <p class="pb-30">
                            India's power distribution sector grapples with challenges that
                            extend beyond ownership models. Financial struggles, regulatory
                            barriers, ageing infrastructure, and political interference
                            persist. The report explores the strengths and weaknesses of
                            public and private Discoms from diverse perspectives.
                        </p>

                        <a href="#" class="btn-main">Read More</a>
                    </div>
                    <div class="dots-nav">
                        <div class="dot active"></div>
                        <div class="dot"></div>
                        <div class="dot"></div>
                    </div>
                </div>

                <div class="our-publications-card">
                    <img loading="lazy" src="{{ asset('front/assets/images/solar-panel.png') }}" alt="Solar Panels" />
                    <div class="card-content">
                        <span class="featured">FEATURED PUBLICATION</span>
                        <h2>
                            Is Privatisation a panacea for India's Electricity Distribution
                            Sector?
                        </h2>
                        <p class="pb-30">
                            India's power distribution sector grapples with challenges that
                            extend beyond ownership models. Financial struggles, regulatory
                            barriers, ageing infrastructure, and political interference
                            persist. The report explores the strengths and weaknesses of
                            public and private Discoms from diverse perspectives.
                        </p>

                        <a href="#" class="btn-main">Read More</a>
                    </div>
                    <div class="dots-nav">
                        <div class="dot active"></div>
                        <div class="dot"></div>
                        <div class="dot"></div>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>
    

    <section class="publications mt-40 mb-40 pt-50">
        <div class="container-fluid">

           
     <div class="header mb-30">
            <div class="header-with-icons">
                <h3 class="">Publications</h3>
            </div>
            <div class="header-icons">
                <img loading="lazy" src="{{ asset('front/assets/images/FunnelSimple.png') }}" id="filter-dropdown-toggle"
                    alt="">
                <img loading="lazy" src="{{ asset('front/assets/images/MagnifyingGlass.png') }}" id="search-toggle"
                    alt="">
                <div class="search-dropdown" id="search-dropdown">
                    <input type="text" placeholder="Search publications..." id="search-input">
                </div>

                @php
                    $isFiltered =
                        request()->filled('year') ||
                        request()->filled('tags') ||
                        request()->filled('theme') ||
                        request()->filled('search');
                @endphp

                <div class="dropdwn-mnu" id="filter-dropdown">
                    <div class="filter-options">
                        @if (!$isFiltered)
                            <button class="filter-btn">All</button>
                        @else
                            <a href="{{ route('publications') }}" class="filter-btn active" id="all-filter">X</a>
                        @endif
                        <div class="right-border pp"></div>
                        <select class="filter-select selected" id="year-select">
                            @foreach ($years as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}</option>
                            @endforeach
                        </select>
                        <div class="right-border pp"></div>

                        <div class="tag-dropdown">
                            <button class="tag-dropdown-toggle">Tags</button>
                            <div class="tag-dropdown-menu">
                                <label class="tag-dropdown-item"><input type="checkbox" class="mr-5"
                                        value="option1">Regulatory and Policy Submissions</label>
                                <label class="tag-dropdown-item"><input type="checkbox" class="mr-5"
                                        value="option2">Papers and Reports</label>
                                <label class="tag-dropdown-item"><input type="checkbox" class="mr-5" value="option3">
                                    Electricity Governance</label>
                                <label class="tag-dropdown-item"><input type="checkbox" class="mr-5" value="option4">
                                    Transition Resilience</label>
                                <label class="tag-dropdown-item"><input type="checkbox" class="mr-5" value="option5"> Low
                                    Carbon</label>
                                <label class="tag-dropdown-item"><input type="checkbox" class="mr-5" value="option6">
                                    Inclusive Renewables</label>
                            </div>
                        </div>


                    </div>
                </div>

            </div>
                <div class="filter-bar">
                    <form method="GET" action="{{ route('publications') }}" id="searchForm">
                    <div class="filter-bar">
                        @php
                            $isFiltered =
                                request()->filled('year') ||
                                request()->filled('tags') ||
                                request()->filled('theme') ||
                                request()->filled('search');
                        @endphp
                        <span>Filter by:</span>
                        @if (!$isFiltered)
                            <button class="filter-btn active" id="all-filter"> All</button>
                        @else
                            <a href="{{ route('publications') }}" class="filter-btn active" id="all-filter">X</a>
                        @endif
                        <div class="right-border"></div>
                        <select id="year-filter" name="year">
                            <option value="">Year</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}</option>
                            @endforeach
                        </select>
                        <div class="right-border"></div>
                        <select id="tags-filter" name="tags">
                            <option value="">Type</option>
                            @foreach ($tags as $type)
                                <option value="{{ $type->id }}" {{ request('tags') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach

                        </select>
                        <div class="right-border"></div>
                        <select id="theme-filter" name="theme">
                            <option value="">Theme</option>
                            @foreach ($themes as $theme)
                                <option value="{{ $theme->id }}"
                                    {{ request('theme') == $theme->id ? 'selected' : '' }}>
                                    {{ $theme->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="search">
                            <span class="search-icon"><i class="fa-solid fa-magnifying-glass" style="cursor:pointer;"
                                    onclick="document.getElementById('searchForm').submit()"></i></span>
                            <input type="text" placeholder="Search" name="search" value="{{ request('search') }}">
                        </div>
                    </div>
                
                    </form>
                </div>
        </div>
                
                
                            @if (count($data))
                <div class="publications-grid">
                    @foreach ($data as $item)
                    
                           <a class="publication-card" href="{{ $item->doc ? Storage::url($item->doc) . '?r=' . Str::random(6) : 'javascript:void(0)' }}"
                                    target="_blank" rel="noopener noreferrer">
                               
                               <div data-title="{{ strtolower($item->title) }}"
                            data-year="{{ $item->publish_date->format('Y') }}"
                            data-tags="{{ implode(',', json_decode($item->tags, true)) }}">
                            <img loading="lazy" src="{{ Storage::url($item->image) }}" alt="Solar Panels" />
                            <div class="grid-card-content">
                                <span class="date-publication">{{ $item->publish_date->format('M Y') }}</span>
                               <h3>
                                    {{ Str::words(strip_tags($item->title), 18, '...') }}
                                    </h3>
                                {{-- @if (count(json_decode($item->tags, true)))
                                    <div class="tags">
                                        @foreach (json_decode($item->tags, true) as $tag)
                                            <span>{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                @endif --}}
                                <div class="tags">
                                    @if ($item->theme_name)
                                        <span>{{ $item->theme_name ? $item->theme_name : '' }}</span>
                                    @endif
                                    @if ($item->type_name)
                                        <span>{{ $item->type_name ? $item->type_name : '' }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                             
                                </a>
                        
                    @endforeach
                </div>
            @endif
        </div>

                
            </div>
            
     


        <!--{{ $data->onEachSide(1)->links('pagination::bootstrap-4') }}-->
    </section>

    @if ($data->count() >= 1)
        <section class="mt-70 osd-slider-lg-view">
            <div class="natio">
                <ul class="pagination">

                    {{-- Previous Page --}}
                    @if ($data->onFirstPage())
                        <li class="disabled"><span>&larr; Previous</span></li>
                    @else
                        <li><a href="{{ $data->appends(request()->except('page'))->previousPageUrl() }}">&larr;
                                Previous</a>
                        </li>
                    @endif

                    {{-- Page Numbers with Ellipsis --}}
                    @for ($page = 1; $page <= $data->lastPage(); $page++)
                        @if ($page == 1 || $page == $data->lastPage() || abs($page - $data->currentPage()) <= 1)
                            @if ($page == $data->currentPage())
                                <li class="active"><a href="javascript:void(0)">{{ $page }}</a></li>
                            @else
                                <li><a
                                        href="{{ $data->appends(request()->except('page'))->url($page) }}">{{ $page }}</a>
                                </li>
                            @endif
                        @elseif ($page == 2 && $data->currentPage() > 3)
                            <li><span>...</span></li>
                        @elseif ($page == $data->lastPage() - 1 && $data->currentPage() < $data->lastPage() - 2)
                            <li><span>...</span></li>
                        @endif
                    @endfor

                    {{-- Next Page --}}
                    @if ($data->hasMorePages())
                        <li><a href="{{ $data->appends(request()->except('page'))->nextPageUrl() }}">Next &rarr;</a></li>
                    @else
                        <li class="disabled"><span>Next &rarr;</span></li>
                    @endif

                </ul>
            </div>
        </section>
        <section class="mt-70 osd-slider-md-view">
            <div class="natio">
                <ul class="pagination">

                    {{-- Previous Page --}}
                    @if ($data->onFirstPage())
                        <li class="disabled"><span>&larr; Previous</span></li>
                    @else
                        <li><a href="{{ $data->appends(request()->except('page'))->previousPageUrl() }}">&larr;
                                Previous</a></li>
                    @endif

                    {{-- Page Numbers with Ellipsis --}}
                    @for ($page = 1; $page <= $data->lastPage(); $page++)
                        @if ($page == 1 || $page == $data->lastPage() || abs($page - $data->currentPage()) <= 1)
                            @if ($page == $data->currentPage())
                                <li class="active"><a href="javascript:void(0)">{{ $page }}</a></li>
                            @else
                                <li><a
                                        href="{{ $data->appends(request()->except('page'))->url($page) }}">{{ $page }}</a>
                                </li>
                            @endif
                        @elseif ($page == 2 && $data->currentPage() > 3)
                            <li><span>...</span></li>
                        @elseif ($page == $data->lastPage() - 1 && $data->currentPage() < $data->lastPage() - 2)
                            <li><span>...</span></li>
                        @endif
                    @endfor

                    {{-- Next Page --}}
                    @if ($data->hasMorePages())
                        <li><a href="{{ $data->appends(request()->except('page'))->nextPageUrl() }}">Next &rarr;</a></li>
                    @else
                        <li class="disabled"><span>Next &rarr;</span></li>
                    @endif

                </ul>
            </div>
        </section>
    @endif

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.getElementById('year-filter').addEventListener('change', function() {
            document.getElementById('searchForm').submit();
        });

        document.getElementById('tag-filter').addEventListener('change', function() {
            document.getElementById('searchForm').submit();
        });
        document.getElementById('theme-filter').addEventListener('change', function() {
            document.getElementById('searchForm').submit();
        });
    </script>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const allButton = document.getElementById('all-filter');
            const yearFilter = document.getElementById('year-filter');
            const tagFilter = document.getElementById('tag-filter');
            const publicationCards = document.querySelectorAll('.publication-card');

            // Function to show all publications
            function showAll() {
                publicationCards.forEach(card => {
                    card.style.display = 'block';
                });
                allButton.classList.add('active');
                yearFilter.value = '';
                tagFilter.value = '';
            }

            // Function to filter publications
            function filterPublications() {
                const selectedYear = yearFilter.value;
                const selectedTag = tagFilter.value;

                publicationCards.forEach(card => {
                    const cardYear = card.querySelector('.date-publication').textContent.split(' ')[1];
                    const cardTags = Array.from(card.querySelectorAll('.tags span'))
                        .map(tag => tag.textContent);

                    const yearMatch = !selectedYear || cardYear === selectedYear;
                    const tagMatch = !selectedTag || cardTags.includes(selectedTag);

                    card.style.display = (yearMatch && tagMatch) ? 'block' : 'none';
                });

                allButton.classList.remove('active');
            }

            // Event Listeners
            allButton.addEventListener('click', function() {
                showAll();
            });

            // Handle select clicks
            yearFilter.addEventListener('mousedown', function() {
                allButton.classList.remove('active');
            });

            tagFilter.addEventListener('mousedown', function() {
                allButton.classList.remove('active');
            });

            yearFilter.addEventListener('change', function() {
                if (this.value === '') {
                    showAll();
                } else {
                    filterPublications();
                }
            });

            tagFilter.addEventListener('change', function() {
                if (this.value === '') {
                    showAll();
                } else {
                    filterPublications();
                }
            });

            // Initialize with all publications shown
            showAll();
        });
    </script> --}}

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const yearSelect = document.getElementById('year-select');
            const tagsSelect = document.getElementById('tags-select');

            function handleSelectChange(select) {
                if (select.value === '') {
                    select.classList.remove('active');
                } else {
                    select.classList.add('active');
                }
            }

            yearSelect.addEventListener('change', function() {
                handleSelectChange(this);
            });

            tagsSelect.addEventListener('change', function() {
                handleSelectChange(this);
            });

            // Initialize state for any pre-selected values
            handleSelectChange(yearSelect);
            handleSelectChange(tagsSelect);
        });
    </script> --}}

    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            const allFilter = document.getElementById("all-filter");
            const yearFilter = document.getElementById("year-filter");
            const tagFilter = document.getElementById("tag-filter");

            // Change background to red when year is selected
            yearFilter.addEventListener("change", () => {
                if (yearFilter.value !== "") {
                    allFilter.classList.remove("active");
                    allFilter.classList.add("changed");
                } else {
                    allFilter.classList.remove("changed");
                }
            });

            // Optional: if tag filter also needs the same logic
            tagFilter.addEventListener("change", () => {
                if (tagFilter.value !== "") {
                    allFilter.classList.remove("active");
                    allFilter.classList.add("changed");
                } else {
                    allFilter.classList.remove("changed");
                }
            });

            // Reset everything when All is clicked
            allFilter.addEventListener("click", () => {
                yearFilter.value = "";
                tagFilter.value = "";
                allFilter.classList.remove("changed");
                allFilter.classList.add("active");
            });
        });
    </script> --}}
@endsection
