@props(['type'])

@php
    $isReport = $type === 'report';
    $title = $isReport ? 'Report waste' : 'Log recycling';
    $dialogId = "new-{$type}";
@endphp

<dialog class="entry-dialog" id="{{ $dialogId }}" aria-labelledby="{{ $dialogId }}-title">
    <div class="dialog-heading">
        <h2 id="{{ $dialogId }}-title">{{ $title }}</h2>
        <form method="dialog">
            <button class="icon-button" type="submit" aria-label="Close preview" autofocus><x-icon name="close" /></button>
        </form>
    </div>

    <p class="form-notice">This form is a preview. Entries can’t be submitted yet.</p>

    <div class="dialog-fields">
        @if ($isReport)
            <label class="field">
                <span>Location</span>
                <input type="text" placeholder="e.g. Block A bin area">
            </label>
            <label class="field">
                <span>Description</span>
                <textarea rows="3" placeholder="Describe what needs attention"></textarea>
            </label>
            <label class="field">
                <span>Photo <small>(optional)</small></span>
                <input type="file" accept="image/*">
                <small>Keep faces and personal details out of the photo.</small>
            </label>
        @else
            <label class="field">
                <span>Material</span>
                <select>
                    <option value="">Choose a material</option>
                    <option>Paper</option>
                    <option>Glass</option>
                    <option>Metal</option>
                </select>
            </label>
            <label class="field">
                <span>Weight (kg)</span>
                <input type="number" min="0.01" step="0.01" placeholder="0.00">
            </label>
        @endif
    </div>

    <div class="dialog-actions">
        <form method="dialog"><button type="submit" class="button button-secondary">Cancel</button></form>
        <button class="button button-primary" type="button" disabled>{{ $isReport ? 'Submit report' : 'Save entry' }}</button>
    </div>
</dialog>
