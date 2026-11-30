type ProdottoProps = {
    nome: string
    prezzo: number
    disponibile: boolean
}

function Prodotto({ nome, prezzo, disponibile}: ProdottoProps) {
    return (
        <div>
            <h2>{nome}</h2>
            <p>Prezzo: {prezzo}</p>
            <p>Disponibilità prodotto: 
                {disponibile ? ' Disponibile' : ' Non disponibile'}
            </p>
        </div>
    )
}

/*Possiamo utilizzare anche la condizione if:

function Messaggio({ disponibile }: { disponibile: boolean }) {
  let testo = ''

  if (disponibile) {
    testo = 'Disponibile'
  } else {
    testo = 'Non disponibile'
  }

  return <p>{testo}</p>
}
*/

export default Prodotto