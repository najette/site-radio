<h2>Nouveau message reçu via le formulaire de contact</h2>

<p><strong>Nom :</strong> {{ $contact['name'] }}</p>
<p><strong>Email :</strong> {{ $contact['email'] }}</p>
<p><strong>Sujet :</strong> {{ $contact['subject'] ?? 'Non spécifié' }}</p>
<p><strong>Message :</strong></p>
<p>{{ $contact['message'] }}</p>
