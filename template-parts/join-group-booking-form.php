<form class="book-tour-form book-form-with-tour join-group-booking-form" method="post" action="<?php echo esc_url(home_url('/booktour')); ?>">
    <input type="hidden" name="booking_type" value="join_group">
    <input type="hidden" name="nameTour" value="">
    <input type="hidden" name="fullNameHidden" value="">
    <input type="hidden" name="duration" value="">
    <input type="hidden" name="idTour" value="">
    <input type="hidden" name="slot" value="">
    <input type="hidden" name="quantity" value="0">
    <input type="hidden" name="rider" value="0">
    <input type="hidden" name="pilion" value="0">
    <input type="hidden" name="startCity" value="">
    <input type="hidden" name="finishCity" value="">
    <input type="hidden" name="tourLevel" value="">
    <input type="hidden" name="usd-hidden" value="">
    <input type="hidden" name="vnd-hidden" value="">
    <input type="hidden" name="usd-deposit-hidden" value="">
    <input type="hidden" name="vnd-deposit-hidden" value="">

    <div class="tour-booking-info-container">
        <div class="tour-booking-info-overview">
            <div class="tourList-slide-info">
                <div class="tourList-slide-info-img">
                    <p><img src="" alt=""></p>
                </div>
                <div class="tourList-slide-info-text">
                    <div class="tour-item-price">
                        <p>From <span>$160 USD</span></p>
                    </div>
                    <p class="tour-item-title"><a href="">Join a Group Tour</a></p>
                    <div class="tour-info-list">
                        <div class="tour-info-detail-item">
                            <p><span>Duration:&nbsp;</span><br><span data-join-duration></span></p>
                        </div>
                        <div class="tour-info-detail-item">
                            <p><span>Destinations:&nbsp;</span><br><span data-join-destination></span></p>
                        </div>
                        <div class="tour-info-detail-item">
                            <p><span>Tour Level:&nbsp;</span><br><span data-join-level></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="book-tour-form-type">
            <p>
                <label>Full name<input type="text" name="fullname" required></label>
                <label>Email<input type="email" name="book-email" required></label>
                <label>Phone<input type="tel" name="book-tel" required></label>
            </p>
            <p>
                <label>Departure Date<input type="date" name="departure-date" readonly required></label>
                <label>End Date<input type="date" name="end-date" readonly required></label>
            </p>
            <p>
                <label>Honda CRF250L<input type="number" name="CRF250L" min="0" value="0"></label>
                <label>Honda CRF300L<input type="number" name="CRF300L" min="0" value="0"></label>
            </p>
            <div class="join-group-booking-form__radio-group">
                <span>Room Type</span>
                <label><input type="radio" name="room_type" value="Twin Room" data-room-key="twin" checked> Twin Room</label>
                <label><input type="radio" name="room_type" value="Single Room" data-room-key="single"> Single Room</label>
            </div>
            <div class="join-group-booking-form__radio-group">
                <span>Support Vehicle</span>
                <label><input type="radio" name="supportVehicle" value="No" checked> No</label>
                <label><input type="radio" name="supportVehicle" value="Yes"> Yes</label>
            </div>
            <p>
                <label>Message<textarea name="book-message"></textarea></label>
            </p>
        </div>

        <div class="book-form-tour-confirm">
            <table>
                <tbody>
                    <tr>
                        <th>Tour</th>
                        <td data-join-summary="tour"></td>
                    </tr>
                    <tr>
                        <th>Total Pax</th>
                        <td><span data-join-summary="pax">0</span></td>
                    </tr>
                    <tr>
                        <th>Room Type</th>
                        <td data-join-summary="room">Twin Room</td>
                    </tr>
                    <tr>
                        <th>Start City - Finish City</th>
                        <td><span data-join-summary="start"></span> - <span data-join-summary="finish"></span></td>
                    </tr>
                    <tr>
                        <th>Departure Date</th>
                        <td data-join-summary="departure"></td>
                    </tr>
                    <tr>
                        <th>End Date</th>
                        <td data-join-summary="end"></td>
                    </tr>
                    <tr>
                        <th>Tour Duration</th>
                        <td data-join-summary="duration"></td>
                    </tr>
                    <tr>
                        <th>Tour Level</th>
                        <td data-join-summary="level"></td>
                    </tr>
                    <tr>
                        <th>Kind of Bikes</th>
                        <td>
                            <div><p>Honda CRF300L <span data-join-summary="crf300">(x0)</span></p></div>
                            <div><p>Honda CRF250L <span data-join-summary="crf250">(x0)</span></p></div>
                        </td>
                    </tr>
                    <tr>
                        <th>Support Vehicle</th>
                        <td data-join-summary="support">No</td>
                    </tr>
                </tbody>
            </table>

            <div class="provisional">
                <div class="provisional-right">
                    <p>$<span class="dollar-price">0</span> USD</p>
                    <p><span class="vietnammese-price">0</span> VND</p>
                </div>
            </div>
            <div class="bank-service-charge">
                <div class="provisional-right">
                    <p>$<span class="dollar-price">0</span> USD</p>
                    <p><span class="vietnammese-price">0</span> VND</p>
                </div>
            </div>
            <div class="total-amount-result">
                <div class="total-amount-result-right">
                    <p>$<span class="dollar-price">0</span> USD</p>
                    <p><span class="vietnammese-price">0</span> VND</p>
                </div>
            </div>
            <div class="payment">
                <p>
                    <button type="submit" name="payment-option" value="Pay deposit">Pay deposit</button>
                    <button type="submit" name="payment-option" value="Pay full">Pay full</button>
                </p>
            </div>
        </div>
    </div>
</form>
