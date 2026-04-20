/**
 * LIKE.JS - Gestion des likes en AJAX
 */

function toggleLike(event) {
    event.preventDefault();
    
    const btn = event.target.closest('.like-btn');
    const critiqueId = btn.dataset.critiqueId;
    const isLiked = btn.dataset.liked === 'true';

    // Vérifier si l'utilisateur est connecté
    if (!critiqueId) {
        alert('Vous devez être connecté pour liker');
        return;
    }

    const formData = new FormData();
    formData.append('critique_id', critiqueId);

    // Récupérer l'URL de base depuis le data attribute du document ou le href
    const baseUrl = document.querySelector('a[href*="/revieweo/"]')?.href.split('/').slice(0, 3).join('/') + '/revieweo/' || '/revieweo/';
    
    fetch(baseUrl + 'critiques/like', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour le bouton
            const icon = btn.querySelector('.like-icon');
            const count = btn.querySelector('.like-count');
            
            btn.dataset.liked = (data.action === 'added') ? 'true' : 'false';
            icon.textContent = (data.action === 'added') ? '❤️' : '🤍';
            count.textContent = data.count;

            // Animation
            btn.classList.add('animate');
            setTimeout(() => btn.classList.remove('animate'), 300);
        } else {
            alert('Erreur: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors du like');
    });
}

// Animations CSS pour les likes
const style = document.createElement('style');
style.textContent = `
.like-btn {
    transition: all 0.2s ease;
}

.like-btn.animate {
    transform: scale(1.2);
}

.like-btn:hover {
    transform: scale(1.1);
}

.like-btn.liked {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}
`;
document.head.appendChild(style);
