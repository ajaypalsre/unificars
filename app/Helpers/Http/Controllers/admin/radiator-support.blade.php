<div class="row">
    <div class="col-md-12">
        <div class="m-1 alert " style="background-color:#f6f5fb;">
            <div class="row">
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="radiator_support_status">
                        <option value="">Status </option>
                        <option value="ok">Ok </option>
                        <option value="notok">Not Ok</option>
                    </select>
                    <div class="error" id="radiator_support_status_error" class="text-danger"></div>
                </div>
                <div class="col-md-6 mt-2">
                    <select class="form-control" required name="radiator_support_condition" id="choices-multiple-remove-button" multiple>
                        <option value=""> Work Done/ Current
                            Condition</option>
                        <option value="Broken">Broken
                        </option>
                        <option value="Replaced">Replaced
                        </option>
                        <option value="repaired">Repaired
                        </option>
                        <option value="Ok">Ok</option>
                        <option value="Dented">Dented</option>
                        <option value="Damaged">Damaged</option>
                        <option value="Rusting">Rusting</option>
                    </select>
                    <div class="error" id="radiator_support_condition_error" class="text-danger"></div>
                </div>
            </div>
        </div>
    </div>
</div>