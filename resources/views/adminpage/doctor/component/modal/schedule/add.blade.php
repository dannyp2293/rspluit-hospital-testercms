<div class="modal fade bd-example-modal-xl modal-schedule-doctor" id="modal-add-schedule" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title" id="exampleModalLongTitle">
                    <h6>Tambah Jadwal - <span id="doctor_name"></span></h6>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="zmdi zmdi-close"></span>
                </button>
            </div>
            <form id="form-add-schedule">
                <div class="modal-body mCustomScrollbar _mCS_5 mCS-autoHide" style="overflow: visible; height: 30em;">
                        <div class="form-group">
                            <label for="day_of_week">Day</label>
                            <select name="day_of_week" id="day_of_week" class="form-control">
                                <option value="">-- Select Day --</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                                <option value="Minggu">Minggu</option>
                            </select>

                            <span id="error-day_of_week" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="start_time">Start Time</label>
                            <div class="input-group date" id="startTime">
                                <input type="text" class="form-control timePicker" id="start_time">
                                <span class="input-group-addon"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                            </div>

                            <span id="error-start_time" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="end_time">End Time</label>
                            <div class="input-group date" id="endTime">
                                <input type="text" class="form-control timePicker" id="end_time">
                                <span class="input-group-addon"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                            </div>

                            <span id="error-end_time" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="medinfras_operational_time_code">Medinfras Operational Time Code</label>
                            <input type="text" name="medinfras_operational_time_code" class="form-control" id="medinfras_operational_time_code"
                                    placeholder="Enter Medinfras operational Time Code">

                            <span id="error-medinfras_operational_time_code" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="location">Location</label>
                            <input type="text" name="location" class="form-control" id="location"
                                    placeholder="Enter Location">

                            <span id="error-location" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="order_no">Order No</label>
                            <input type="text" name="order_no" class="form-control" id="order_no"
                                    placeholder="Enter Order No">

                            <span id="error-order_no" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <input type="text" name="note" class="form-control" id="note"
                                    placeholder="Enter Note">

                            <span id="error-note" class="text-danger"></span>
                        </div>

                        <div class="form-group">
                            <label for="session">Session</label>
                            <input type="number" name="session" class="form-control" id="session"
                                    placeholder="Enter Session">

                            <span id="error-session" class="text-danger"></span>
                        </div>

                        <div class="custom-control custom-checkbox checkbox-primary form-check">
                            <input type="checkbox" name="is_open_ended" class="custom-control-input"
                                id="is_open_ended">
                            <label class="custom-control-label" for="is_open_ended">Is Open Ended</label>
                        </div>

                        <div class="custom-control custom-checkbox checkbox-primary form-check">
                            <input type="checkbox" name="is_active" class="custom-control-input"
                                id="is_active">
                            <label class="custom-control-label" for="is_active">Is Active</label>
                        </div>

                        <input type="hidden" id="doctor_id" name="doctor_id">

                        <button type="button" class="btn btn-success mt-2" id="btn-save-schedule">Submit</button>
                        <button type="button" class="btn btn-primary mt-2" id="btn-back-from-add-schedule">Back</button>
                </div>
            </form>
        </div>
    </div>
</div>
