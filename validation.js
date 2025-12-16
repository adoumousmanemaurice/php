// ================================================
// VALIDATION CÔTÉ CLIENT
// Fichier : validation.js
// ================================================

document.addEventListener('DOMContentLoaded', function() {
    
    // ================================================
    // VALIDATION DU FORMULAIRE D'INSCRIPTION
    // ================================================
    
    const inscriptionForm = document.getElementById('inscriptionForm');
    
    if (inscriptionForm) {
        const motDePasse = document.getElementById('mot_de_passe');
        const confirmerMdp = document.getElementById('confirmer_mdp');
        const passwordError = document.getElementById('password-error');
        
        // Vérifier la correspondance des mots de passe en temps réel
        function verifierMotsDePasse() {
            if (confirmerMdp.value && motDePasse.value !== confirmerMdp.value) {
                passwordError.style.display = 'block';
                confirmerMdp.setCustomValidity('Les mots de passe ne correspondent pas');
            } else {
                passwordError.style.display = 'none';
                confirmerMdp.setCustomValidity('');
            }
        }
        
        // Écouter les changements
        motDePasse.addEventListener('input', verifierMotsDePasse);
        confirmerMdp.addEventListener('input', verifierMotsDePasse);
        
        // Validation avant soumission
        inscriptionForm.addEventListener('submit', function(e) {
            verifierMotsDePasse();
            
            if (motDePasse.value !== confirmerMdp.value) {
                e.preventDefault();
                passwordError.style.display = 'block';
                confirmerMdp.focus();
                return false;
            }
            
            // Vérifier la longueur du mot de passe
            if (motDePasse.value.length < 6) {
                e.preventDefault();
                alert('Le mot de passe doit contenir au moins 6 caractères.');
                motDePasse.focus();
                return false;
            }
        });
    }
    
    // ================================================
    // VALIDATION DU TÉLÉPHONE (FRANCE)
    // ================================================
    
    const telephoneInput = document.getElementById('telephone');
    
    if (telephoneInput) {
        telephoneInput.addEventListener('input', function(e) {
            // Supprimer tous les caractères non numériques
            let value = e.target.value.replace(/\D/g, '');
            
            // Limiter à 10 chiffres
            if (value.length > 10) {
                value = value.substring(0, 10);
            }
            
            e.target.value = value;
        });
    }
    
    // ================================================
    // CONFIRMATION AVANT SUPPRESSION
    // ================================================
    
    const deleteButtons = document.querySelectorAll('.btn-delete');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
                return false;
            }
        });
    });
    
    // ================================================
    // AUTO-HIDE MESSAGES APRÈS 5 SECONDES
    // ================================================
    
    const messages = document.querySelectorAll('.message');
    
    messages.forEach(message => {
        setTimeout(() => {
            message.style.transition = 'opacity 0.5s';
            message.style.opacity = '0';
            setTimeout(() => {
                message.remove();
            }, 500);
        }, 5000);
    });
    
});
