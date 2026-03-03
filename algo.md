# Entity
# Entity Carre 
 type Carre =Classe
 Debut
  prive cote:entier 

  public Carre()
  Debut 
  Fin
  public Carre(D cote:entier)
  Debut 
    this.setCote(cote)
  Fin
  public fonction perimetre():entier
   Debut 
    retourner this.cote * 4
  Fin
   public fonction surface():entier
   Debut 
    retourner this.cote * this.cote
  Fin
   public fonction diagonale():entier
   Debut 
     retourner sqrt(2*sqr(this.cote))
  Fin
  public fonction toString():chaine
   Debut 
     retourner "Cote :",this.cote," Surface: ",this.surface(),"Perimetre :",this.perimetre()," Diagonale :",this.diagonale()
  Fin
 FinClasse
# Entity Rectangle

 type Rectangle =Classe
 Debut
  prive longeur:entier 
   prive largeur:entier 
  public Rectangle()
  Debut 
  Fin
  public Rectangle(D longeur:entier,largeur:entier )
  Debut 
    this.setLongeur(longeur)
     this.setLargeur(largeur)
  Fin
  public fonction perimetre():entier
   Debut 
    retourner 2*(this.longeur +  this.largeur)
  Fin
   public fonction surface():entier
   Debut 
    retourner this.longeur * this.largeur
  Fin
   public fonction diagonale():entier
   Debut 
     retourner sqrt(sqr(this.longeur)+ sqr(this.largeur))
  Fin
   public fonction toString():chaine
   Debut 
     retourner "Longueur :",this.longeur,"Largeur :",this.largeur," Surface: ",this.surface(),"Perimetre :",this.perimetre()," Diagonale :",this.diagonale()
  Fin
 FinClasse



# App 
const N=100
type TabCarre=tableau[1..N]Carre
type TabRectangle=tableau[1..N]Rectangle
type App=Classe
Debut
    prive App()
    Debut 
    Fin
    public static procedure  main()
    var i,choix:entier typeFig:entier
        carres:TabCarre nbreCarre:entier
        rectangles:TabRectangle nbreRec:entier
      long,larg,  cote:entier
    Debut
    nbreCarre<--0
    nbreRec<--0
       faire
          Ecrire("1-Ajouter Figure")
          Ecrire("2-Lister Figure")
          Ecrire("3-Quitter")
          lire(choix)
          cas  (choix) vaut
            1: //Ajouter Figure
              Ecrire("1-Carre;2-Rectangle")
              lire(typeFig)
              si(typeFig=1) alors
                 nbreCarre<--nbreCarre +1 
                  carres[nbreCarre]<--new Carre()
                  Ecrire("Entrer le cote du carre")
                  lire(cote)
                  carres[nbreCarre].setCote(cote)
              sinon 
                 si(typeFig=2) alors 
                  Ecrire("Entrer la longueur du Rectangle")
                  lire(long)
                   Ecrire("Entrer la largeur du Rectangle")
                  lire(larg)
                  nbreRec<--nbreRec +1 
                  rectangles[nbreRec]<--new Rectangle(long,larg)
                 sinon
                   Ecrire ("Mauvais")
                 Fsi
            2: //Lister les Figures
                pour(i<-1;i<=nbreCarre;i<-i+1) faire
                   Ecrire(carres[i].toString())
                Fpour
                 pour(i<-1;i<=nbreRec;i<-i+1) faire
                   Ecrire(rectangles[i].toString())
                Fpour
          FinCas
          
       Tantque(choix!=3)
    Fin
FinClasse
