<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide d'Administration - CoWorking Space</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#2a1f1f] text-white min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-[#3a2a2a] shadow-lg border-b border-yellow-500/20 p-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-yellow-500 to-yellow-400 rounded-lg flex items-center justify-center">
                    <i class="fas fa-question-circle text-[#2a1f1f] text-lg font-bold"></i>
                </div>
                <h1 class="text-xl font-bold text-yellow-300">Guide d'Administration</h1>
            </div>
            <a href="/admin" class="text-yellow-400 hover:text-yellow-300">
                <i class="fas fa-arrow-left mr-2"></i>Retour Admin
            </a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-6">
        
        <!-- Guide d'ajout d'espace -->
        <div class="bg-[#3a2a2a] rounded-xl p-6 border border-yellow-500/20 mb-8">
            <h2 class="text-2xl font-bold text-yellow-300 mb-6">
                <i class="fas fa-plus-circle mr-2"></i>Comment Ajouter un Espace
            </h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Champs obligatoires -->
                <div>
                    <h3 class="text-lg font-semibold text-yellow-200 mb-4">📋 Champs Obligatoires</h3>
                    <div class="space-y-4">
                        <div class="bg-[#2a1f1f] p-4 rounded-lg border-l-4 border-red-400">
                            <h4 class="font-semibold text-red-300">Nom de l'espace</h4>
                            <p class="text-gray-300 text-sm">Minimum 3 caractères, maximum 255</p>
                            <p class="text-yellow-200 text-sm mt-1">✅ Exemple: "Salle de réunion Executive"</p>
                        </div>
                        
                        <div class="bg-[#2a1f1f] p-4 rounded-lg border-l-4 border-red-400">
                            <h4 class="font-semibold text-red-300">Type d'espace</h4>
                            <p class="text-gray-300 text-sm">Choisir parmi les options disponibles</p>
                            <div class="text-yellow-200 text-sm mt-1">
                                <p>✅ Bureau privé</p>
                                <p>✅ Salle de réunion</p>
                                <p>✅ Espace ouvert</p>
                                <p>✅ Cabine téléphonique</p>
                                <p>✅ Zone de collaboration</p>
                            </div>
                        </div>
                        
                        <div class="bg-[#2a1f1f] p-4 rounded-lg border-l-4 border-red-400">
                            <h4 class="font-semibold text-red-300">Capacité</h4>
                            <p class="text-gray-300 text-sm">Entre 1 et 100 personnes</p>
                            <p class="text-yellow-200 text-sm mt-1">✅ Exemple: 10</p>
                        </div>
                        
                        <div class="bg-[#2a1f1f] p-4 rounded-lg border-l-4 border-red-400">
                            <h4 class="font-semibold text-red-300">Prix par heure</h4>
                            <p class="text-gray-300 text-sm">Entre 0 et 1000€</p>
                            <p class="text-yellow-200 text-sm mt-1">✅ Exemple: 25.00</p>
                        </div>
                    </div>
                </div>
                
                <!-- Conseils -->
                <div>
                    <h3 class="text-lg font-semibold text-yellow-200 mb-4">💡 Conseils Importants</h3>
                    <div class="space-y-4">
                        <div class="bg-[#2a1f1f] p-4 rounded-lg border-l-4 border-green-400">
                            <h4 class="font-semibold text-green-300">Adresse complète</h4>
                            <p class="text-gray-300 text-sm">Minimum 10 caractères</p>
                            <p class="text-yellow-200 text-sm mt-1">✅ "123 Avenue Mohammed V, Casablanca, Maroc"</p>
                            <p class="text-red-200 text-sm">❌ "Casablanca"</p>
                        </div>
                        
                        <div class="bg-[#2a1f1f] p-4 rounded-lg border-l-4 border-green-400">
                            <h4 class="font-semibold text-green-300">Description détaillée</h4>
                            <p class="text-gray-300 text-sm">Minimum 20 caractères, maximum 1000</p>
                            <p class="text-yellow-200 text-sm mt-1">✅ Décrivez les équipements, l'ambiance, les services inclus</p>
                        </div>
                        
                        <div class="bg-[#2a1f1f] p-4 rounded-lg border-l-4 border-blue-400">
                            <h4 class="font-semibold text-blue-300">Case "Disponible"</h4>
                            <p class="text-gray-300 text-sm">⚠️ TRÈS IMPORTANT</p>
                            <p class="text-yellow-200 text-sm mt-1">✅ Toujours cochée pour les nouveaux espaces</p>
                            <p class="text-red-200 text-sm">❌ Si décochée, l'espace n'apparaîtra PAS dans le dashboard</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Problèmes courants -->
        <div class="bg-[#3a2a2a] rounded-xl p-6 border border-yellow-500/20 mb-8">
            <h2 class="text-2xl font-bold text-yellow-300 mb-6">
                <i class="fas fa-exclamation-triangle mr-2"></i>Problèmes Courants et Solutions
            </h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div class="bg-red-500/10 border border-red-500/30 rounded-lg p-4">
                        <h3 class="font-semibold text-red-300 mb-2">❌ L'espace n'apparaît pas dans le dashboard</h3>
                        <div class="text-sm text-gray-300 space-y-1">
                            <p><strong>Cause :</strong> Case "Disponible" décochée</p>
                            <p><strong>Solution :</strong> Modifier l'espace et cocher "Disponible"</p>
                        </div>
                    </div>
                    
                    <div class="bg-red-500/10 border border-red-500/30 rounded-lg p-4">
                        <h3 class="font-semibold text-red-300 mb-2">❌ Erreur "Le type doit être..."</h3>
                        <div class="text-sm text-gray-300 space-y-1">
                            <p><strong>Cause :</strong> Type personnalisé non autorisé</p>
                            <p><strong>Solution :</strong> Utiliser uniquement les types prédéfinis</p>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div class="bg-red-500/10 border border-red-500/30 rounded-lg p-4">
                        <h3 class="font-semibold text-red-300 mb-2">❌ Erreur "L'adresse doit contenir..."</h3>
                        <div class="text-sm text-gray-300 space-y-1">
                            <p><strong>Cause :</strong> Adresse trop courte</p>
                            <p><strong>Solution :</strong> Écrire l'adresse complète avec ville et pays</p>
                        </div>
                    </div>
                    
                    <div class="bg-red-500/10 border border-red-500/30 rounded-lg p-4">
                        <h3 class="font-semibold text-red-300 mb-2">❌ Erreur "La description doit contenir..."</h3>
                        <div class="text-sm text-gray-300 space-y-1">
                            <p><strong>Cause :</strong> Description trop courte</p>
                            <p><strong>Solution :</strong> Écrire au moins 20 caractères</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checklist -->
        <div class="bg-[#3a2a2a] rounded-xl p-6 border border-yellow-500/20">
            <h2 class="text-2xl font-bold text-yellow-300 mb-6">
                <i class="fas fa-check-square mr-2"></i>Checklist Avant Validation
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-[#2a1f1f] p-4 rounded-lg">
                    <h3 class="font-semibold text-green-300 mb-3">✅ Vérifications Obligatoires</h3>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li>☐ Nom descriptif et unique</li>
                        <li>☐ Type sélectionné dans la liste</li>
                        <li>☐ Capacité réaliste (1-100)</li>
                        <li>☐ Prix compétitif (0-1000€)</li>
                        <li>☐ Adresse complète avec ville</li>
                        <li>☐ Description détaillée (20+ caractères)</li>
                        <li>☐ Case "Disponible" cochée</li>
                    </ul>
                </div>
                
                <div class="bg-[#2a1f1f] p-4 rounded-lg">
                    <h3 class="font-semibold text-blue-300 mb-3">💡 Vérifications Optionnelles</h3>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li>☐ Image de qualité ajoutée</li>
                        <li>☐ Description mentionnant les équipements</li>
                        <li>☐ Prix cohérent avec le type d'espace</li>
                        <li>☐ Capacité adaptée à la taille</li>
                        <li>☐ Vérification après ajout dans le dashboard</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
