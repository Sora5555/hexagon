<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if (request()->routeIs("rhytm.*"))
        <link rel="stylesheet" href="{{ asset("./styles/rhytmlab.css") }}">
    @elseif(request()->routeIs("dice.*"))
        <link rel="stylesheet" href="{{ asset("./styles/dice.css") }}">
    @elseif(request()->routeIs("rps.*"))
        <link rel="stylesheet" href="{{ asset("./styles/rps.css") }}">
    @endif
    <link rel="stylesheet" href="{{ asset("./styles/style.css") }}">
    <title>Hexagon</title>
</head>

<body>
    <style>
        .attack {
            animation-name: attack;
            animation-duration: var(--animationTiming);
            animation-timing-function: var(--animationEase);
            transform: translateX(var(--animation-distance))
        }

        .hidden {
            display: none !important;
        }


        .return {
            animation-name: restorePos;
            animation-duration: 1s;
            animation-timing-function: ease-out;
            transform: translateX(0);
        }


        @keyframes restorePos {
            0% {
                transform: translateX(var(--animation-distance));
            }

            100% {
                transform: translateX(0);
            }
        }

        @keyframes attack {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(var(--animation-distance));
            }
        }
    </style>
    @include("layouts.includes.navbar")
    @yield("content")
</body>

</html>