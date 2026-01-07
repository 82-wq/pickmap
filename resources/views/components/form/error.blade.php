@error(isset($name))
    <div class="invalid-feedback">{{ isset($message) ? $message : ''}}</div>
@enderror
