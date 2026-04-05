document.addEventListener('click', (e)=>{
    if(e.target.matches('.btn-delete')){
    if(!confirm('Delete this contact?')) e.preventDefault();
    }
    });