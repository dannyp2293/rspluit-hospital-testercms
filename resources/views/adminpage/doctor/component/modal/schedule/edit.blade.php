<div class="modal fade bd-example-modal-xl modal-edit-schedule-doctor" id="modal-edit-schedule-doctor" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title" id="exampleModalLongTitle">
                    <h6>Edit Jadwal - <span id="name_doctor"></span></h6>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="zmdi zmdi-close"></span>
                </button>
            </div>
            <form id="form-edit-schedule">
                <div class="modal-body mCustomScrollbar _mCS_5 mCS-autoHide" style="overflow: visible; height: 30em;">
                        <div class="form-group">
                            <label for="day_of_week">Day</label>
                            <select name="day_of_week" id="day_of_week" class="form-control day_of_week">
                                <option value="">-- Select Day --</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                                <option value="Minggu">Minggu</option>
                            </select>

                            <span id="error-edit-day_of_week" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="start_time">Start Time</label>
                            <div class="input-group date" id="startTimeEdit">
                                <input type="text" class="form-control timePicker start_time" id="start_time">
                                <span class="input-group-addon"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                            </div>

                            <span id="error-edit-start_time" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="end_time">End Time</label>
                            <div class="input-group date" id="endTimeEdit">
                                <input type="text" class="form-control timePicker end_time" id="end_time">
                                <span class="input-group-addon"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                            </div>

                            <span id="error-edit-end_time" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="medinfras_operational_time_code">Medinfras Operational Time Code</label>
                            <input type="text" name="medinfras_operational_time_code" class="form-control medinfras_operational_time_code" id="medinfras_operational_time_code"
                                    placeholder="Enter Medinfras Operational Time Code">

                            <span id="error-edit-medinfras_operational_time_code" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="location">Location</label>
                            <input type="text" name="location" class="form-control location" id="location"
                                    placeholder="Enter Location">

                            <span id="error-edit-location" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="order_no">Order No</label>
                            <input type="text" name="order_no" class="form-control order_no" id="order_no"
                                    placeholder="Enter Order No">

                            <span id="error-edit-order_no" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <input type="text" name="note" class="form-control note" id="note"
                                    placeholder="Enter Notes">

                            <span id="error-edit-note" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="session">Session</label>
                            <input type="number" name="session" class="form-control session" id="session"
                                    placeholder="Enter Session">

                            <span id="error-edit-session" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input is_open_ended is_open_endedCheckbox" type="checkbox">
                                <label class="form-check-label" for="inlineCheckbox1">Is Open Ended</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input is_active is_activeCheckbox" type="checkbox">
                                <label class="form-check-label" for="inlineCheckbox2">Is Active</label>
                            </div>
                        </div>

                        <input type="hidden" name="doctor_id" class="doctor_id" id="doctor_id">
                        <input type="hidden" name="schedule_id" class="schedule_id" id="schedule_id">

                        <button type="button" class="btn btn-success mt-2" id="btn-update-schedule">Submit</button>
                        <button type="button" class="btn btn-primary mt-2" id="btn-back-from-edit-schedule">Back</button>
                </div>
            </form>
        </div>
    </div>
</div>
