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

                        <input type="hidden" name="doctor_id" class="doctor_id" id="doctor_id">
                        <input type="hidden" name="schedule_id" class="schedule_id" id="schedule_id">

                        <button type="button" class="btn btn-success mt-2" id="btn-update-schedule">Submit</button>
                        <button type="button" class="btn btn-primary mt-2" id="btn-back-schedule">Back</button>
                </div>
            </form>
        </div>
    </div>
</div>
