<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div class="card">
        <table style=" padding: 10px 0px; ">
            <tr>
                <td style="color: orange">CAR225</td>
                <td style="text-align: end">Le {{ date( 'd-m-Y') }} à {{ date( 'H:i') }}</td>
            </tr>
        </table>

        <div class="card-body">
            <div class="">
                @if($page == 'trip')
                    <table class="">
                        <thead>
                        <tr>
                            <th>@lang('Reference')</th>
                            <th class="text-left">@lang('First name') & @lang('Last name')</th>
                            <th>N° Téléphone</th>
                            <th>Mode de <br> paiement</th>
                            <th>
                                @lang('Person_sos') / <br>
                                @lang('Mobile_person_sos') <br>
                            </th>
                            <th>Nb @lang('Tickets')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($passengers as $item)
                            <tr>
                                <td data-label="@lang('id')" style="text-align: center">
                                    {{ $item->reference }}
                                </td>
                                <td data-label="@lang('Title')" class="text-left">
                                    {{ $item->first_name }} {{ $item->last_name }}
                                    @if($item->user_id)
                                        <div class="text--blue block" style="font-size: 10px; color: deepskyblue">@utilisateur {{$general->sitename($pageTitle ?? '')}}</div>
                                    @endif
                                </td>
                                <td data-label="@lang('Departure day')" style="text-align: center">
                                    {{ $item->mobile }}
                                </td>
                                <td data-label="@lang('Departure day')" style="text-align: center">
                                    @if($item->status == 1)
                                        En ligne
                                    @elseif($item->status == 2)
                                        En Espèce
                                    @else
                                        Anormale
                                    @endif
                                </td>

                                <td data-label="@lang('Departure day')" >
                                    {{ $item->person_sos }} <br>
                                    {{ $item->mobile_person_sos }}
                                </td>
                                <td data-label="@lang('Departure day')" style="text-align: center">
                                    {{ $item->ticket_count }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="" colspan="100%">{{ __($emptyMessage) }}</td>
                            </tr>
                        @endforelse

                        </tbody>
                    </table>
                @endif

                @if($page == 'passenger')
                    <div style="display: flex; padding-top: 40px">
                        <img src="data:image/png;base64, {!! $qrP !!}" style="width: 15%">
                        <span style=" padding-left: 10px;">
                            <span style="text-decoration: underline;">Information sur le passager</span><br>
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        *
        {
            font-size: 10px;
            font-family: "Georama", sans-serif;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td
        {
            padding: 5px;
        }
        table
        {
            width: 100%;
            border-collapse: collapse;
        }
        thead
        {
            background: #b3d7ff;
            padding: 20px;
        }
        th
        {
            padding-bottom: 10px;
            padding-top: 10px;
        }
        td
        {
            padding-bottom: 10px;
            padding-top: 10px;

        }
    </style>
</body>
</html>
