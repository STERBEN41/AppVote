Le dossier principale du projet s'appelle AppVote2 il contient la page d'accueil, de deconnexion et les dossiers Assets, Class, Config, Features, Uploads et Views. 
Le dossier Assets contient les compléments de l'application on y retrouve 2 dossiers Css et img qui contiennent respectivement Le style CSS de chaques page (Views) et les images utilisér sur l'interface front de l'application. 
Le dossier Class quant à lui contient les differentes classe utilisér dans le cadre de notre application donc la class Candidature, Scrutin, Users et Vote. 
Le dossier Config contient le fichier contenant les données de connexion à la base de données. 
Dans le dossier Features on retrouve 3 traitements php à savoir le traitement de déconnexion et de connexions dans auth.php, le traitement de vote dans voter.php et le traitement d'ajout de candidature te creation de scrutin de vote dans maker.php . 
Uploads est un dossier de recupérations on y retrouve les photos des candidat après leur candidature. 
Enfin le dossier Views contient les différentes pages de front-end de l'application à savoir, la page d'inscription et de connexion, la page de liste des candidats, de scrutins, de resultat et pour l'admin le dashboard et la page admin en plus.

Pour le fonctionnement l'utilisateur crée un compte et se connecte grace à son email et un mot de passe, il a ensuite acces à la page d'accueil, de srcutin et de liste des candidats. Il n'a droit qu'a un vote par srcutin.
Les candidats sont des users déjà inscrit, il sont ajouter ensuite à la liste par l'admin qui se charge de créer des scrutins et y ajouter des candidats.
Chaque scrutin à une date de debut et une date de fin, voter avant ou après ces dates sont impossibles.
