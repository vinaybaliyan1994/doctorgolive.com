

        <form action="{{ url('doctors') }}" method="get" novalidate="novalidate" class="search-form">

            <div class="banner-search w-100">

                <div class="search-box w-100">

                    <div class="row p-0 justify-content-center">

                        <div class="col-md-9 search-sec">

                            <div class="row no-gutters">

                            <div class="col-md-5">

                                <div class="search-location  pl-5 mt-2 pl-0">

                                    <select class="form-control select2 searchLocation" id="location" name="location">

                                        <option value="">Select location</option>

                                        @if (request('location'))

                                            <option value="{{ request('location') }}" selected>

                                                {{ request('location') }}

                                            </option>

                                        @endif

                                    </select>

                                </div>

                            </div>

                            <div class="col-md-5">

                                <div class="search-service pl-5 mt-2 pl-0">

                                    @php

                                        $location = request('location');



                                        $specialities = App\Models\Doctor::with('speciality')

                                            ->where('city', 'LIKE', "%{$location}%")

                                            ->get(['id', 'title', 'address', 'category_id']);

                                    @endphp

                                    <select class="form-control select2" id="search-service" name="speciality">

                                        <option value="">Search by Speciality or Service</option>

                                        @if (request('speciality'))

                                            @foreach ($specialities as $speciality)

                                                <option value="{{ $speciality->id }}"

                                                    {{ $speciality->id == request('speciality') ? 'selected' : '' }}>

                                                    {{$speciality->speciality->title  ?? '' }}

                                                </option>

                                            @endforeach

                                        @endif

                                    </select>

                                </div>

                            </div>

                            <div class="col-md-2">

                                <button type="submit" class="btn btn-danger wrn-btn mt-2"><i class="fa fa-search"

                                        aria-hidden="true"></i></button>

                            </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </form>



