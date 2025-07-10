<div class="row">
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>RHS </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="quarter_panel_rhs_status">
                        <option value="">Status </option>
                        <option value="ok">Ok </option>
                        <option value="notok">Not Ok</option>
                    </select>
                    <div class="error" id="quarter_panel_rhs_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="quarter_panel_rhs_condition" id="choices-multiple-remove-button" multiple>
                        <option value=""> Work Done/ Current
                            Condition</option>
                        <option value="scratched">Scratched
                        </option>
                        <option value="repainted">Repainted
                        </option>
                        <option value="repaired">Repaired
                        </option>
                        <option value="Replaced">Replaced
                        </option>
                        <option value="Faded">Faded</option>
                        <option value="Ok">Ok</option>
                        <option value="Dented">Dented</option>
                        <option value="Damaged">Damaged</option>
                        <option value="Rusting">Rusting</option>
                    </select>
                    <div class="error" id="quarter_panel_rhs_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <h5>LHS </h5>
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="quarter_panel_lhs_status">
                        <option value="">Status </option>
                        <option value="ok">Ok </option>
                        <option value="notok">Not Ok</option>
                    </select>
                    <div class="error" id="quarter_panel_lhs_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="quarter_panel_lhs_condition" id="choices-multiple-remove-button" multiple>
                        <option value=""> Work Done/ Current
                            Condition</option>
                        <option value="scratched">Scratched
                        </option>
                        <option value="repainted">Repainted
                        </option>
                        <option value="repaired">Repaired
                        </option>
                        <option value="Replaced">Replaced
                        </option>
                        <option value="Faded">Faded</option>
                        <option value="Ok">Ok</option>
                        <option value="Dented">Dented</option>
                        <option value="Damaged">Damaged</option>
                        <option value="Rusting">Rusting</option>
                    </select>
                    <div class="error" id="quarter_panel_lhs_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <label>Choose Image</label>
            <input type="file" class='form-control' placeholder="Step Name" name="image[]" accept="image/*">
        </div>
    </div>
</div>