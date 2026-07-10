@props(['action'])

<div x-data="{ type: 'call', connected: null }" class="bg-white rounded-xl border border-slate-200 p-6">
    <h3 class="text-sm font-semibold text-slate-700 uppercase tracking-wide mb-4">Log Outreach Attempt</h3>

    <form method="POST" action="{{ $action }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Attempt Type</label>
            <select name="attempt_type" x-model="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="call">Voice Call</option>
                <option value="text">Text Message</option>
                <option value="visit">Visit</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Attempt Date/Time</label>
            <input type="datetime-local" name="attempt_date" value="{{ now()->format('Y-m-d\TH:i') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>

        {{-- Call branch --}}
        <div x-show="type === 'call'" x-cloak class="space-y-4 border-l-2 border-indigo-100 pl-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Did they connect?</label>
                <select name="connected" x-model="connected" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">—</option>
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>

            <div x-show="connected === '1'" x-cloak class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Interested in FOTA (discipleship class)?</label>
                    <select name="fota_discussed" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">—</option>
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Was a physical visit scheduled?</label>
                    <select name="visit_scheduled" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">—</option>
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Scheduled Visit Date/Time</label>
                    <input type="datetime-local" name="scheduled_visit_date" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div x-show="connected === '0'" x-cloak class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Was a text message sent instead?</label>
                    <select name="sms_sent" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">—</option>
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Text content / reason</label>
                    <textarea name="sms_content" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
            </div>
        </div>

        {{-- Text branch --}}
        <div x-show="type === 'text'" x-cloak class="space-y-4 border-l-2 border-indigo-100 pl-4">
            <input type="hidden" name="sms_sent" value="1" x-bind:disabled="type !== 'text'">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Text content</label>
                <textarea name="sms_content" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
        </div>

        {{-- Visit branch --}}
        <div x-show="type === 'visit'" x-cloak class="space-y-4 border-l-2 border-indigo-100 pl-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Did the officer visit?</label>
                <select name="visited" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">—</option>
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Conversation Summary</label>
                <textarea name="conversation_summary" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Spiritual / Follow-up Notes</label>
                <textarea name="spiritual_notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 pt-2 border-t border-slate-100">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Next Follow-up Date</label>
                <input type="date" name="next_follow_up_date" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex items-end">
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="hidden" name="not_interested" value="0">
                    <input type="checkbox" name="not_interested" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                    Not interested / decline further contact
                </label>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Feedback Notes</label>
            <textarea name="feedback_notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
        </div>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg px-4 py-2">
            Log Attempt
        </button>
    </form>
</div>
