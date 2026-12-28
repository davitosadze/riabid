@extends('email.layout')
@section('content')
    <table id="u_content_heading_3" style="font-family:'Montserrat',sans-serif;" role="presentation" cellpadding="0"
        cellspacing="0" width="100%" border="0">
        <tbody>
            <tr>
                <td class="v-container-padding-padding"
                    style="overflow-wrap:break-word;word-break:break-word;padding:37px 10px 10px;font-family:'Montserrat',sans-serif;"
                    align="left">

                    <h1 class="v-font-size"
                        style="margin: 0px; color: black; line-height: 140%; text-align: center; word-wrap: break-word; font-family: 'Montserrat',sans-serif; font-size: 32px; font-weight: 400;">
                        <strong>Thank you for your Purchase!</strong>
                    </h1>

                </td>
            </tr>
        </tbody>
    </table>

    <table id="u_content_text_4" style="font-family:'Montserrat',sans-serif;" role="presentation" cellpadding="0"
        cellspacing="0" width="100%" border="0">
        <tbody>
            <tr>
                <td class="v-container-padding-padding"
                    style="overflow-wrap:break-word;word-break:break-word;padding:10px 70px 35px;font-family:'Montserrat',sans-serif;"
                    align="left">

                    <div class="v-font-size"
                        style="font-size: 14px; line-height: 190%; text-align: center; word-wrap: break-word;">
                        <p style="line-height: 190%;">Here is your product <a
                                href="https://riabid.com/store/{{ $artwork_id }}"> {{ $artist_name }}
                                {{ $artwork_name }}</a></p>
                        <p style="line-height: 190%;"> </p>
                        <p style="line-height: 190%;"> Delivery time for international countries is 10-14 working days</p>
                        <p style="line-height: 190%;"> </p>
                        <p style="line-height: 190%;">Delivery within Georgia takes 2 working days</p>
                    </div>

                </td>
            </tr>
        </tbody>
    </table>
@endsection
