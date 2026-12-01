@php
    /** @var \Illuminate\Database\Eloquent\Collection $cropsData */
@endphp
@extends('layouts.app')
@section('table')

    <div id="hero">
        <div id="seasons">
            <div id="spring"><p data-value="1">Spring<p></div>
            <div id="summer"><p data-value="2">Summer<p></div>
            <div id="autumn"><p data-value="3">Autumn<p></div>
            <div id="winter"><p data-value="4">Winter<p></div>
        </div>
        <div id="planner">
    @php $days = ["M","T","W","Th","F","Sa","Su"]; @endphp

    @for($i = -6; $i < 29; $i++)
        <div class="day @if($i < 1)dayName row1 @endif @if($i % 7 == 0)col7 @endif @if(($i - 1) % 7 == 0)col1 @endif @if($i > 21)row4 @endif">

            @if($i > 0)
                <p>{{ $i }}</p>
                <div class="plantedCrops">
                    @foreach($cropsData->where('day', $i) as $plan)
                        <img src="images/{{ $plan->getCrop->image }}" alt="{{ $plan->getCrop->name }} " class='miniPlantedCrop' ">
                    @endforeach
                </div>
            @else
                <p>{{ $days[$i + 6] }}</p>
            @endif
        </div>
    @endfor
        </div>
    </div>
@endsection

@section("plant")
    <div id="plantWrap">
        <div id="plantHero">
            <h2>Plant crops</h2>
            <form action="/plantCrop" method="POST" id="plantForm">
                @csrf
                <label for="crops">Crops</label>
                <select name="crops" id="crops">
                    <button>
                        <selectedcontent></selectedcontent>
                    </button>
                    <option value="0">Chose Crop</option>
                </select>
                <label for="ammount">Ammount</label>
                <input type="number" name="ammount" id="ammount" min="0">
                <label for="fertilizer">Fertelizer</label>
                <select name="fertilizer" id="fertilizer">
                    <button>
                        <selectedcontent></selectedcontent>
                    </button>
                    <option value="0">Chose Fertilizer</option>
                </select>
                <input type="submit" name="submit" id="submit" value="Plant">
            </form>
            <div id="plantsOnDay"></div>
        </div>
    </div>
@endsection


@section('')