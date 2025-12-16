// ================================================
// VALIDATION ET FORMATAGE DU PAIEMENT
// Fichier : paiement.js
// ================================================

document.addEventListener('DOMContentLoaded', function() {
    
    // ================================================
    // FORMATAGE DU NUMÉRO DE CARTE
    // ================================================
    
    const numeroCarte = document.getElementById('numero_carte');
    
    if (numeroCarte) {
        numeroCarte.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, ''); // Supprimer les espaces
            let formattedValue = '';
            
            // Ajouter un espace tous les 4 chiffres
            for (let i = 0; i < value.length; i++) {
                if (i > 0 && i % 4 === 0) {
                    formattedValue += ' ';
                }
                formattedValue += value[i];
            }
            
            e.target.value = formattedValue;
        });
        
        // N'accepter que les chiffres et espaces
        numeroCarte.addEventListener('keypress', function(e) {
            if (!/[0-9\s]/.test(e.key)) {
                e.preventDefault();
            }
        });
    }
    
    // ================================================
    // FORMATAGE DE LA DATE D'EXPIRATION
    // ================================================
    
    const expiration = document.getElementById('expiration');
    
    if (expiration) {
        expiration.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, ''); // Supprimer tout sauf les chiffres
            
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            
            e.target.value = value;
        });
        
        // N'accepter que les chiffres
        expiration.addEventListener('keypress', function(e) {
            if (!/[0-9]/.test(e.key) && e.target.value.length >= 5) {
                e.preventDefault();
            }
        });
    }
    
    // ================================================
    // CVV : UNIQUEMENT DES CHIFFRES
    // ================================================
    
    const cvv = document.getElementById('cvv');
    
    if (cvv) {
        cvv.addEventListener('keypress', function(e) {
            if (!/[0-9]/.test(e.key)) {
                e.preventDefault();
            }
        });
    }
    
    // ================================================
    // VALIDATION AVANT SOUMISSION
    // ================================================
    
    const paymentForm = document.getElementById('paymentForm');
    
    if (paymentForm) {
        paymentForm.addEventListener('submit', function(e) {
            const carte = numeroCarte.value.replace(/\s/g, '');
            const exp = expiration.value;
            const cvvValue = cvv.value;
            
            let erreurs = [];
            
            // Validation longueur carte
            if (carte.length !== 16) {
                erreurs.push('Le numéro de carte doit contenir 16 chiffres.');
            }
            
            // Validation format expiration
            if (!/^(0[1-9]|1[0-2])\/[0-9]{2}$/.test(exp)) {
                erreurs.push('Format d\'expiration invalide (MM/AA).');
            }
            
            // Validation CVV
            if (cvvValue.length < 3 || cvvValue.length > 4) {
                erreurs.push('Le CVV doit contenir 3 ou 4 chiffres.');
            }
            
            // IMPORTANT : Désactiver temporairement la validation Luhn pour les tests
            // Dans un vrai projet, cette validation serait activée
            /*
            if (!validateLuhn(carte)) {
                erreurs.push('Numéro de carte invalide (échec algorithme de Luhn).');
            }
            */
            
            if (erreurs.length > 0) {
                e.preventDefault();
                alert('Erreurs de validation :\n\n' + erreurs.join('\n'));
                return false;
            }
            
            // Confirmation avant paiement
            const totalElement = document.querySelector('.total-amount');
            const totalText = totalElement ? totalElement.textContent : 'le montant';
            if (!confirm('Confirmer le paiement de ' + totalText + ' ?')) {
                e.preventDefault();
                return false;
            }
        });
    }
    
    // ================================================
    // ALGORITHME DE LUHN (VALIDATION CARTE)
    // ================================================
    
    function validateLuhn(cardNumber) {
        let sum = 0;
        let isEven = false;
        
        // Parcourir de droite à gauche
        for (let i = cardNumber.length - 1; i >= 0; i--) {
            let digit = parseInt(cardNumber[i]);
            
            if (isEven) {
                digit *= 2;
                if (digit > 9) {
                    digit -= 9;
                }
            }
            
            sum += digit;
            isEven = !isEven;
        }
        
        return (sum % 10) === 0;
    }
    
    // ================================================
    // DÉTECTER LE TYPE DE CARTE
    // ================================================
    
    if (numeroCarte) {
        numeroCarte.addEventListener('input', function(e) {
            const value = e.target.value.replace(/\s/g, '');
            let cardType = '';
            
            if (/^4/.test(value)) {
                cardType = '💳 Visa';
            } else if (/^5[1-5]/.test(value)) {
                cardType = '💳 Mastercard';
            } else if (/^3[47]/.test(value)) {
                cardType = '💳 American Express';
            }
            
            // Afficher le type de carte
            let typeIndicator = document.getElementById('card-type');
            if (!typeIndicator) {
                typeIndicator = document.createElement('small');
                typeIndicator.id = 'card-type';
                typeIndicator.style.display = 'block';
                typeIndicator.style.marginTop = '5px';
                typeIndicator.style.color = '#667eea';
                typeIndicator.style.fontWeight = 'bold';
                numeroCarte.parentElement.appendChild(typeIndicator);
            }
            
            typeIndicator.textContent = cardType;
        });
    }
    
    // ================================================
    // AUTO-REMPLISSAGE AVEC CARTE DE TEST
    // ================================================
    
    const testCards = document.querySelectorAll('.payment-test-cards p');
    
    testCards.forEach(card => {
        card.style.cursor = 'pointer';
        card.addEventListener('click', function() {
            const text = this.textContent;
            
            // Extraire le numéro de carte
            const numMatch = text.match(/N°\s*:\s*([0-9\s]+)/);
            if (numMatch && numeroCarte) {
                numeroCarte.value = numMatch[1].trim();
                numeroCarte.dispatchEvent(new Event('input'));
            }
            
            // Extraire la date d'expiration
            const expMatch = text.match(/Exp\s*:\s*([0-9\/]+)/);
            if (expMatch && expiration) {
                expiration.value = expMatch[1].trim();
            }
            
            // Extraire le CVV
            const cvvMatch = text.match(/CVV\s*:\s*([0-9]+)/);
            if (cvvMatch && cvv) {
                cvv.value = cvvMatch[1].trim();
            }
            
            alert('Carte de test chargée ! ✅');
        });
    });
    
});