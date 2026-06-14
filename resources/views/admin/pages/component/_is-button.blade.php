<div class="d-flex justify-content-center">
    <div class="card border-dark mb-4 m-3">
        <div class="card-header bg-dark text-light d-flex justify-content-between">
            <h5 class="text-white">Is Visible On Home</h5>
        </div>
        <div class="card-body">
            <div class="input-group">
                <input type="checkbox" id="home" name="home" class="nativeCheckbox" netliva-switch
                    data-active-text="Active" data-passive-text="InActive" data-active-color="#0A0"
                    data-passive-color="#C00" {{ old('home', $data->home ?? false) ? 'checked' : '' }}>
            </div>
        </div>
    </div>

    <div class="card border-dark mb-4 m-3">
        <div class="card-header bg-dark text-light d-flex justify-content-between">
            <h5 class="text-white">Is Visible On Header</h5>
        </div>
        <div class="card-body">
            <div class="input-group">
                <input type="checkbox" id="home" name="header" class="nativeCheckbox" netliva-switch
                    data-active-text="Active" data-passive-text="InActive" data-active-color="#0A0"
                    data-passive-color="#C00" {{ old('header', $data->header ?? false) ? 'checked' : '' }}>
            </div>
        </div>
    </div>

    <div class="card border-dark mb-4 m-3">
        <div class="card-header bg-dark text-light d-flex justify-content-between">
            <h5 class="text-white">Is Visible On Footer</h5>
        </div>
        <div class="card-body">
            <div class="input-group">
                <input type="checkbox" id="footer" class="nativeCheckbox" name="footer" netliva-switch
                    data-active-text="Active" data-passive-text="InActive" data-active-color="#0A0"
                    data-passive-color="#C00" {{ old('footer', $data->footer ?? false) ? 'checked' : '' }}>
            </div>
        </div>
    </div>
    <div class="card border-dark mb-4 m-3">
        <div class="card-header bg-dark text-light d-flex justify-content-between">
            <h5 class="text-white">Status</h5>

        </div>
        <div class="card-body">
            <div class="input-group">
                <select name="status" class="form-control">
                    <option value="1" {{ old('status', $data->status ?? '') == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status', $data->status ?? '') == 0 ? 'selected' : '' }}>InActive</option>
                </select>
            </div>
        </div>
    </div>
</div>
