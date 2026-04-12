<?php

?>

// Gestion de l'affichage/masquage du mot de passe
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.querySelector('.toggle-password');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleIcon.textContent = '👁️';
    }
}

// Validation d'email
function validateEmail(email) {
    const re = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
    return re.test(email);
}

// Affichage des messages
function showMessage(message, type) {
    const messageDiv = document.getElementById('message');
    messageDiv.textContent = message;
    messageDiv.className = `message ${type}`;
    
    // Effacer le message après 5 secondes
    setTimeout(() => {
        messageDiv.textContent = '';
        messageDiv.className = 'message';
    }, 5000);
}

// Gestion de la connexion
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const remember = document.getElementById('remember').checked;
    
    // Validation des champs
    if (!email || !password) {
        showMessage('Veuillez remplir tous les champs', 'error');
        return;
    }
    
    if (!validateEmail(email)) {
        showMessage('Veuillez entrer une adresse email valide', 'error');
        return;
    }
    
    if (password.length < 6) {
        showMessage('Le mot de passe doit contenir au moins 6 caractères', 'error');
        return;
    }
    
    // Simulation d'authentification (à remplacer par une vraie API)
    // Ici, nous simulons une vérification avec des identifiants de démo
    const demoUsers = [
        { email: 'demo@example.com', password: 'demo123' },
        { email: 'user@test.com', password: 'password' }
    ];
    
    const user = demoUsers.find(u => u.email === email && u.password === password);
    
    if (user) {
        // Gestion de "Se souvenir de moi"
        if (remember) {
            localStorage.setItem('rememberedEmail', email);
            localStorage.setItem('remembered', 'true');
        } else {
            localStorage.removeItem('rememberedEmail');
            localStorage.removeItem('remembered');
        }
        
        showMessage('Connexion réussie ! Redirection...', 'success');
        
        // Simulation de redirection après connexion
        setTimeout(() => {
            // Rediriger vers la page d'accueil ou le tableau de bord
            // window.location.href = 'dashboard.html';
            console.log('Redirection vers le tableau de bord');
            alert('Connexion réussie ! Bienvenue ' + email);
        }, 1500);
    } else {
        showMessage('Email ou mot de passe incorrect', 'error');
        
        // Animation de secousse pour le formulaire
        const form = document.getElementById('loginForm');
        form.style.animation = 'shake 0.5s ease-in-out';
        setTimeout(() => {
            form.style.animation = '';
        }, 500);
    }
});

// Animation de secousse
const style = document.createElement('style');
style.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }
`;
document.head.appendChild(style);

// Charger l'email mémorisé si "Se souvenir de moi" était activé
function loadRememberedEmail() {
    const remembered = localStorage.getItem('remembered');
    const rememberedEmail = localStorage.getItem('rememberedEmail');
    
    if (remembered === 'true' && rememberedEmail) {
        document.getElementById('email').value = rememberedEmail;
        document.getElementById('remember').checked = true;
    }
}

// Gestionnaire pour le lien d'inscription
document.getElementById('registerBtn').addEventListener('click', function(e) {
    e.preventDefault();
    showMessage('Fonctionnalité d\'inscription à venir', 'success');
    // Rediriger vers la page d'inscription
    // window.location.href = 'register.html';
});

// Gestionnaire pour le lien "Mot de passe oublié"
document.querySelector('.forgot-link').addEventListener('click', function(e) {
    e.preventDefault();
    const email = document.getElementById('email').value.trim();
    
    if (email && validateEmail(email)) {
        showMessage(`Un email de réinitialisation a été envoyé à ${email}`, 'success');
    } else {
        showMessage('Veuillez entrer votre email pour réinitialiser votre mot de passe', 'error');
    }
});

// Empêcher la soumission du formulaire avec Entrée dans certains cas
document.getElementById('password').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('loginForm').dispatchEvent(new Event('submit'));
    }
});

// Validation en temps réel pour l'email
document.getElementById('email').addEventListener('blur', function() {
    const email = this.value.trim();
    if (email && !validateEmail(email)) {
        showMessage('Format d\'email invalide', 'error');
        this.style.borderColor = '#ef4444';
    } else {
        this.style.borderColor = '#e1e5e9';
    }
});

// Charger les données sauvegardées au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    loadRememberedEmail();
    
    // Ajouter des effets de focus
    const inputs = document.querySelectorAll('.input-icon input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
});
