<table class="table table-bordered table-prescription">
    <thead>
        <tr>
            <th>Standard images</th>
            <th></th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        <tr class="prescription-row">
            <td>
                <label>Select</label>
                <select class="form-control" required name="title[]">
                    <option value=""> Select</option>
                    <option value="Tyres">Tyres </option>
                    <option value="Main Images">Main Images </option>
                    <option value="Dickey, Bonnet Append"> Dickey/Bonnet Append</option>
                    <option value="Interior">Interior</option>
                    <option value="Vinplate"> Vinplate</option>
                    <option value="Silencer ">Silencer</option>
                    <option value="Bumper ">Bumper</option>
                    <option value="Fender ">Fender</option>
                    <option value="Door ">Door</option>
                    <option value="Quater Pennel ">Quater Pennel</option>
                    <option value="Running Board ">Running Board</option>
                    <option value="Dicky Door ">Dicky Door</option>
                    <option value="Bonnet ">Bonnet</option>
                    <option value="Taillight ">Taillight</option>
                    <option value="Headlight ">Headlight</option>
                    <option value="Boot Floor ">Boot Floor</option>
                    <option value="Front Windshield/ Rear Window ">Front Windshield/ Rear Windshield
                    </option>
                    <option value="A Pillers ">A Pillers</option>
                    <option value="B Pillers ">B Pillers</option>
                    <option value="C Pillers ">C Pillers</option>
                    <option value="Engine Oil Oipstic ">Engine Oil Oipstic</option>
                </select>
            </td>
            <td>
                <label>Choose Image</label>
                <input type="file" class="form-control my-image-field" placeholder="Step Name" name="image[]"
                    accept="image/*">
            </td>
            <td><a class="delete-row btn-danger  btn-sm"
                    style="cursor: pointer; margin:20px 0px 0px 10px;"><i class="fa fa-trash"></i> </a></td>
        </tr>
    </tbody>
    <tfoot>
        <tr>
            <td><a class="add-new btn-sm btn-success" style="cursor: pointer;">+ Add </a></td>
        </tr>
    </tfoot>
</table>