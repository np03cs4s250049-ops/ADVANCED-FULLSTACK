// Shared search/pagination behaviour. Use textContent so record data cannot inject HTML.
function setupRecords({type, endpoint, base}) {
    const student = type === 'student';
    const input = document.getElementById(type + '-search');
    const body = document.getElementById(student ? 'student-table-body' : 'course-results');
    const status = document.getElementById(type + '-status');
    const previous = document.getElementById('student-previous');
    const next = document.getElementById('student-next');
    const pageLabel = document.getElementById('student-page');
    const columns = student ? 5 : 6;
    let timer, controller, currentPage = 1, lastPage = 1, revision = 0;
    const element = (tag, content, classes) => {
        const item = document.createElement(tag);
        item.textContent = content ?? '';
        if (classes) item.className = classes;
        return item;
    };
    function message(text) {
        const row = element('tr'), cell = element('td', text);
        cell.colSpan = columns;
        row.append(cell); body.replaceChildren(row);
    }
    function buildTableRow(record) {
        const row = element('tr');
        const values = student ? [record.id,record.name,record.email,record.phone] :
            [record.id,record.name,record.duration,'Rs. '+Number(record.fee).toFixed(2),record.difficulty];
        values.forEach(value => row.append(element('td', value)));
        const actions = element('td', '', 'actions');
        const url = base + '/' + encodeURIComponent(record.id);
        for (const [label, path] of [['View',url],['Edit',url+'/edit']]) {
            const link = element('a',label); link.href = path; actions.append(link);
        }
        const form=element('form','','inline-form'); form.method='POST'; form.action=url;
        form.addEventListener('submit', e => { if (!confirm('Delete this record?')) e.preventDefault(); });
        for (const [name,value] of [['_token',document.querySelector('meta[name="csrf-token"]').content],['_method','DELETE']]) {
            const field=element('input'); field.type='hidden'; field.name=name; field.value=value; form.append(field);
        }
        const button=element('button','Delete','btn danger');button.type='submit';form.append(button);
        actions.append(form); row.append(actions); return row;
    }
    function updatePagination() {
        if (!student) return;
        previous.disabled = currentPage <= 1; next.disabled = currentPage >= lastPage;
        pageLabel.textContent = 'Page '+currentPage+' of '+lastPage;
    }
    async function load(page=1) {
        const requestRevision=++revision;
        controller?.abort(); controller=new AbortController();
        const url=new URL(endpoint,location.origin);
        url.search=new URLSearchParams({search:input.value,...(student?{page}: {})});
        status.textContent='Loading…';
        if(student) { previous.disabled=true; next.disabled=true; }
        try {
            const response=await fetch(url,{signal:controller.signal,headers:{Accept:'application/json'}});
            if(!response.ok) throw new Error('HTTP '+response.status);
            const data=await response.json();
            if(requestRevision!==revision) return;
            const records=student?data.students:data;
            if(records.length) body.replaceChildren(...records.map(buildTableRow));
            else message('No '+type+'s found.');
            if(student){ currentPage=data.current_page;lastPage=data.last_page;updatePagination(); }
            status.textContent=student?data.total+' student(s) found.':records.length+' course(s) found.';
        } catch(error) {
            if(error.name==='AbortError'||requestRevision!==revision) return;
            status.textContent='Could not load records. Please try again.';
            updatePagination();
        }
    }
    input.addEventListener('input',()=>{
        clearTimeout(timer); controller?.abort(); ++revision;
        timer=setTimeout(()=>load(1),300);
    });
    if(student) {
        previous.addEventListener('click',()=>{if(currentPage>1) load(currentPage-1);});
        next.addEventListener('click',()=>{if(currentPage<lastPage) load(currentPage+1);});
        load(1);
    }
}
