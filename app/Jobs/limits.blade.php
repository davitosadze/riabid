@extends('layout')
@section('title', 'Limits')

@section('container')

<div>
    <div class="container settings">
        <div class="flex">
          <ul>
            <li><a href="/profile">Profile</a></li>
            <li><a href="/profile/security">Security</a></li>
            <li><a href="/profile/limits">Levels & Limits</a></li>
            <li><a href="/profile/addresses">Addresses</a></li>
          </ul>
        </div>
        <div>
          <button id="connectMeta" class="main-button secondary" style="padding:10px;  border-radius:5px; " onclick="updateBalance()">Connect to Metamask</button>

            <h2>Your Current Plan: {{$planTxt}}</h2>
            <h2>AVAL: 0</h2>

            <div class="mainpage">
            <div style="grid-template-columns: repeat(2, 1fr);" class="packages">
              <div class="flex column title-package">
                <p>&nbsp</p>
                <p>Requirements</p>
                <p>Max Limit</p>
                <p>Order Limit</p>
                <p>Discount</p>
                <p>Free Shipping</p>
                <p>Giveaways</p>
              </div>
              @if($plan == 0)
              <div class="flex column package">
                <p class="title">IRON</p>
                <p>Free</p>
                <p>$250 / Day</p>
                <p>5 / m</p>
                <p>0%</p>
                <p>X</p>
                <p>X</p>
              </div>
              @elseif($plan == 1)
              <div class="flex column package">
                <p class="title">BRONZE</p>
                <p>5000 AVAL</p>
                <p>$1000 / Day</p>
                <p>25 / m</p>
                <p>2.5%</p>
                <p>X</p>
                <p>X</p>
              </div>
              @elseif($plan == 2)
              <div class="flex column package">
                <p class="title">SILVER</p>
                <p>10000 AVAL</p>
                <p>$25000 / Day</p>
                <p>50 / m</p>
                <p>5%</p>
                <p>X</p>
                <p>+</p>
              </div>
              @elseif($plan == 3)
              <div class="flex column package">
                <p class="title">GOLD</p>
                <p>50000 AVAL</p>
                <p>$10000 / Day</p>
                <p>100 / m</p>
                <p>10%</p>
                <p>+</p>
                <p>+</p>
              </div>
              @elseif($plan == 4)
              <div class="flex column package">
                <p class="title">DIAMOND</p>
                <p>100000 AVAL</p>
                <p>Unlimited</p>
                <p>Unlimited</p>
                <p>15%</p>
                <p>+</p>
                <p>+</p>
              </div>
              @endif
            </div>
            </div>

        </div>
      </div>
 
@endsection
