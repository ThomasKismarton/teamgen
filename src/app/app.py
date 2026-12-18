# Imports required resources
from xml.etree.ElementTree import tostring
import csv
from flask import Flask
from flask_restful import Resource, Api
import json
import random
import requests

baseAPI = "https://pokeapi.co/api/v2"
set_data = requests.get("https://pkmn.github.io/smogon/data/sets/gen9.json").json()

# Sets up the application
app = Flask(__name__)
api = Api(app)

# # Set up MySql connection -- Outdated approach
# mydb = mysql.connector.connect(
#     user="root",
#     password="pwd",
#     host="mysql",
#     port="3306",
#     database="teams"
# )

# cursor = mydb.cursor()

# def typeGet(primary, secondary):
#         if (primary == "random"):
#             if (secondary == "random"):
#                 return " "
#             else:
#                 return "WHERE Type2 = \'" + secondary + "\'"
#         elif (secondary == "random"):
#             return "WHERE Type1 = \'" + primary + "\'"
#         else:
#             return "WHERE Type1 IN (\'" + primary + "\'," + "\'" + secondary + "\')" + " OR Type2 IN (\'" + primary + "\'," + "\'" + secondary + "\')"

# class GenTeam(Resource):
#     def get(self, teamsize, primary, secondary):
#         types = typeGet(primary, secondary)
#         cursor.execute("Select * FROM pokemon " + types + "\n ORDER BY RAND() \n LIMIT " + teamsize + ";")
#         poke = cursor.fetchall()
#         pokelist = []
#         for pokelement in poke:
#             pokestats = {
#                 'PokeID': pokelement[0],
#                 'Name': pokelement[1],
#                 'Type1': pokelement[2],
#                 'Type2': pokelement[3],
#                 'IsFullyEvolved': pokelement[4],
#                 'IsLegendary': pokelement[5]
#             }
#             pokelist.append(pokestats)
#         return {
#             'Pokemon': pokelist
#         }

class Example(Resource):
    def get(self):
        return {
            'Greetings': ['hello', 'heya', 'hola', 'whats poppin']
        }

def followChain(evo_chain):
    while(evo_chain['evolves_to'] != []):
        evo_chain = evo_chain['evolves_to'][0]
    return evo_chain['species']['url']


class TeamGen2(Resource):
    def get(self, teamsize):
        # Typecast parameters and initialize data structures
        team_ids = []
        i = 0
        team = {}
        teamsize = int(teamsize)
        # Generate 1-6 random pokemon
        while i < teamsize:
            # Pick a random evolution chain
            evo_id = random.randint(1, 540)
            try:
                evo_chain = requests.get(baseAPI + '/evolution-chain/' + str(evo_id), timeout=5).json()
                # Proceed down evolution chain
                evo_mon = requests.get(followChain(evo_chain['chain'])).json()
                poke_data = requests.get(baseAPI + '/pokemon/' + str(evo_mon['id']), timeout=5).json()
                # Grab a competitive moveset
                # print(poke_data['name'], flush=True)
                movesets = set_data[str.capitalize(poke_data['name'])]
                comp_set = movesets[next(iter(movesets))]
                set_details = comp_set[next(iter(comp_set))]
                if (set_details):
                # Add it to the team
                    if not poke_data['id'] in team_ids:
                        team_ids.append(poke_data['id'])
                        poke_data['competitive_data'] = set_details
                        team[i] = poke_data
                        i = i+1
                else:
                    i = i-1
            except:
                print('Evolution chain not found', flush = True)
        return team

api.add_resource(Example, '/')
api.add_resource(TeamGen2, '/teamgen/<teamsize>')

if __name__ == "__main__":
    app.run(debug=True, port=80, host='0.0.0.0')
