(() => {
    const form = document.getElementById('video-upload-form');
    if (!form) return;
    const status = document.getElementById('bunny-upload-status');
    const progress = document.getElementById('bunny-upload-progress');
    const pause = document.getElementById('bunny-upload-pause');
    let upload;
    let busy = false;
    let paused = false;
    const labels = {ready: 'جاهز للمشاهدة', uploading: 'في انتظار اكتمال الرفع', processing: 'جارٍ تجهيز الفيديو', failed: 'فشل تجهيز الفيديو؛ احذفه وأعد الرفع'};
    const setBusy = (value) => {
        busy = value;
        form.querySelectorAll('input, select, button[type="submit"]').forEach(input => input.disabled = value);
    };
    window.addEventListener('beforeunload', event => {
        if (busy) { event.preventDefault(); event.returnValue = ''; }
    });
    pause.addEventListener('click', async () => {
        if (!upload) return;
        if (paused) {
            upload.start();
            pause.textContent = 'إيقاف مؤقت';
        } else {
            await upload.abort();
            pause.textContent = 'استكمال الرفع';
        }
        paused = !paused;
    });
    form.addEventListener('submit', async event => {
        if (document.getElementById('video_type').value !== 'bunny') return;
        event.preventDefault();
        if (busy) return;
        const file = document.getElementById('video_file').files[0];
        if (!file || !window.tus) {
            status.textContent = 'اختر ملف فيديو وتأكد من اتصال الإنترنت ثم حاول مجددًا.';
            return;
        }
        const data = new FormData(form);
        // File bytes go directly to Bunny, never through the application server.
        data.delete('video_file');
        const key = `bunny:${form.dataset.course}:${file.name}:${file.size}:${file.lastModified}`;
        let saved;
        try { saved = JSON.parse(localStorage.getItem(key)); } catch (_) { saved = null; }
        if (saved) data.set('resume_id', saved.id);
        setBusy(true);
        status.textContent = 'جارٍ تجهيز الرفع…';
        try {
            const response = await fetch(form.dataset.bunnyUrl, {
                method: 'POST', body: data, headers: {Accept: 'application/json'},
            });
            const credentials = await response.json();
            if (!response.ok) {
                if ([404, 409].includes(response.status)) {
                    localStorage.removeItem(key);
                    throw new Error('راجع حالة الفيديو في القائمة. لو لم يكتمل الرفع، أعد المحاولة.');
                }
                throw new Error(credentials.message || 'تعذّر تجهيز الرفع. حاول مجددًا.');
            }
            try { localStorage.setItem(key, JSON.stringify({id: credentials.id, videoId: credentials.videoId})); } catch (_) {}
            upload = new tus.Upload(file, {
                endpoint: credentials.endpoint,
                headers: credentials.headers,
                chunkSize: 10 * 1024 * 1024,
                retryDelays: [0, 3000, 5000, 10000, 20000],
                removeFingerprintOnSuccess: true,
                fingerprint: () => Promise.resolve(`bunny-${credentials.videoId}-${file.size}-${file.lastModified}`),
                metadata: {filetype: file.type || 'video/mp4', title: data.get('title')},
                onProgress(sent, total) {
                    const percent = Math.round(sent / total * 100);
                    progress.value = percent;
                    status.textContent = `جارٍ الرفع: ${percent}%`;
                },
                onError() {
                    status.textContent = 'توقف الرفع. اضغط حفظ وإضافة الفيديو لاستكمال نفس الملف.';
                    pause.classList.add('hidden');
                    setBusy(false);
                },
                onSuccess() {
                    localStorage.removeItem(key);
                    status.textContent = 'اكتمل الرفع. جارٍ تجهيز الفيديو للمشاهدة…';
                    setBusy(false);
                    window.location.reload();
                },
            });
            const previous = await upload.findPreviousUploads();
            if (saved?.videoId === credentials.videoId && previous.length) {
                upload.resumeFromPreviousUpload(previous[0]);
            }
            progress.classList.remove('hidden');
            pause.classList.remove('hidden');
            pause.textContent = 'إيقاف مؤقت';
            paused = false;
            upload.start();
        } catch (error) {
            status.textContent = error.message;
            setBusy(false);
        }
    });

    // Reconcile durable upload records even if the browser was closed after upload.
    document.querySelectorAll('[data-bunny-status]').forEach(element => {
        if (['ready', 'failed'].includes(element.dataset.state)) return;
        let attempts = 0;
        const poll = async () => {
            try {
                const response = await fetch(element.dataset.bunnyStatus, {headers: {Accept: 'application/json'}});
                if (!response.ok) throw new Error();
                const data = await response.json();
                element.textContent = labels[data.status] || labels.processing;
                if (['ready', 'failed'].includes(data.status)) return;
            } catch (_) {
                element.textContent = 'تعذّر تحديث الحالة. أعد تحميل الصفحة للمحاولة مجددًا.';
            }
            if (++attempts < 180) setTimeout(poll, 15000);
        };
        setTimeout(poll, Math.random() * 3000);
    });
})();
