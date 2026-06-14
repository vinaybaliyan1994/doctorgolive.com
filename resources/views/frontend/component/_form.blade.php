<form class="actionAjaxForm need-validation" action="{{ route('enquiry') }}" method="post" id="booking-form" novalidate>
    @csrf
    <div class="booking-form-wrapper">
        <div class="custom-input-group">
            <input type="text" placeholder="Your Full Name" id="name" name="name" required>
        </div>
        <div class="row no-gutters">
            <div class="col-sm-6">
                <div class="custom-input-group">
                    <input class="form-control" type="email" placeholder="Your Email" id="email" name="email"
                        required>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="custom-input-group">
                    <input type="tel" class="form-control" placeholder="Phone" id="phone" name="phone"
                        required>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-sm-6">
                <div class="custom-input-group">
                    <i class="bi bi-chevron-down"></i>
                    <select id="ticket_type" name="ticket_type" class="form-control" required>

                        <option value="" selected>Tickets Type</option>
                        <option value="1">Tickets Type 1</option>
                        <option value="2">Tickets Type 2</option>
                        <option value="3">Tickets Type 3</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-6 col-6">
                <div class="custom-input-group">
                    <i class="bi bi-chevron-down"></i>
                    <select id="truist-adult" name="adult" class="form-control" required>

                        <option value="" selected>Adult</option>
                        <option value="1"> 1</option>
                        <option value="2"> 2</option>
                        <option value="3"> 3</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-6 col-6">
                <div class="custom-input-group ">
                    <i class="bi bi-chevron-down"></i>
                    <select id="doctorist-child" name="child" class="form-control" required>

                        <option value="" selected>Child</option>
                        <option value="1"> 1</option>
                        <option value="2">2</option>
                        <option value="3"> 3</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="custom-input-group">
                    <i class="bi bi-calendar3"></i>
                    <input placeholder="Select your date" type="text" name="check_in"
                        class="calendar datepicker2 form-control" required>
                </div>
            </div>
        </div>


        <div class="custom-input-group">
            <textarea rows="2" name="message" placeholder="Your message" class="form-control"></textarea>
        </div>
        <div class="custom-input-group">
            <div class="submite-btn">
                <button type="submit">Book Now</button>
            </div>
        </div>
    </div>
</form>
