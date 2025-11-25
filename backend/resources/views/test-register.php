<form method="POST" action="/api/v1/register">
  @csrf
  <input name="nom" placeholder="Nom" value="Test"><br>
  <input name="prenom" placeholder="Prénom" value="User"><br>
  <input name="adresse" placeholder="Adresse" value="Testadr"><br>
  <input name="telephone" value="+212600000000"><br>
  <input name="dateNaissance" type="date" value="1990-01-01"><br>
  <input name="email" type="email" value="test.user@example.com"><br>
  <input name="motDePass" type="password" value="secret123"><br>
  <select name="role">
    <option value="apprenant">Apprenant</option>
    <option value="enseignant">Enseignant</option>
    <option value="admin">Admin</option>
  </select><br>
  <button type="submit">Register</button>
</form>
