@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">{{ __('Buy Cookies') }}</div>

                    <div class="card-body">

                        <div class="container">
                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <h5>{{ $errors->first() }}</h5>
                                </div>
                            @endif
                            @if (Session::has('success'))
                                <div class="alert alert-success" role="alert">
                                    <h5>{{ Session::get('success') }}</h5>
                                </div>
                            @endif

                            <form action="{{ route('buy-cookies') }}" method="POST">
                                @csrf
                                <label for="cars">Buy Cookies : </label>
                                <select name="cookies" id="cookies">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                </select>
                                <br><br>
                                <input type="submit" value="Submit">
                            </form>
                        </div>
                    </div>
                    <div class="card-header" style="margin-top:20px;">{{ __('Purchase History') }}</div>
                    <div class="card-body">

                        <div class="container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Cookies</th>
                                        <th scope="col">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($history) > 0)
                                    @php $count=1; @endphp
                                        @foreach ($history as $historyDetails)
                                            <tr>
                                                <th scope="row">{{$count}}</th>
                                                <td>{{ date('M-d-Y', strtotime($historyDetails->created_at)) }}</td>
                                                <td>{{ $historyDetails->cookies }}</td>
                                                <td>{{ '$' . number_format($historyDetails->cookies, 2) }}</td>
                                            </tr>
                                            @php $count++; @endphp
                                        @endforeach
                                    @else
                                    <tr>

                                        <td colspan="4">No purchase history</td>

                                    </tr>
                                    @endif



                                </tbody>
                            </table>
                        </div>
                    </div>




                </div>
            </div>
        </div>
    </div>
@endsection
